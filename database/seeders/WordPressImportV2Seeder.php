<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Support\Str;

class WordPressImportV2Seeder extends Seeder
{
    // WordPress user ID → author data
    // Añade aquí cualquier autor nuevo que aparezca en wp_postsv2.sql
    private array $wpAuthors = [
        1  => ['name' => 'Redacción',          'slug' => 'redaccion',       'email' => 'redaccion@yociudadano.mx'],
        4  => ['name' => 'Redacción',          'slug' => 'redaccion',       'email' => 'redaccion@yociudadano.mx'],
        5  => ['name' => 'Jonathan Álvarez',   'slug' => 'jalvarez',        'email' => 'jonathan@yociudadano.mx'],
        10 => ['name' => 'Abraham Rubio',      'slug' => 'arubio',          'email' => 'abraham@yociudadano.mx'],
        13 => ['name' => 'Elizabeth Ramos',    'slug' => 'elizabeth-ramos', 'email' => 'elizabeth@yociudadano.mx'],
    ];

    private array $categoryPatterns = [
        'sociedad'        => 'sociedad',
        'comunidades'     => 'comunidades',
        'gobierno'        => 'gobierno',
        'investigaciones' => 'investigaciones',
        'medioambiente'   => 'medioambiente',
        'soluciones'      => 'soluciones',
        'cultura'         => 'cultura',
    ];

    public function run(): void
    {
        $sqlFile = database_path('data/wp_postsv2.sql');

        if (!file_exists($sqlFile)) {
            $this->command->error("Archivo no encontrado: database/data/wp_postsv2.sql");
            return;
        }

        $authorMap   = $this->seedAuthors();
        $categoryMap = Category::pluck('id', 'slug')->toArray();
        $defaultCat  = $categoryMap['sociedad'] ?? Category::first()->id;

        $this->command->info('Leyendo wp_postsv2.sql...');
        $posts = $this->parseSqlFile($sqlFile);
        $this->command->info(count($posts) . ' registros encontrados.');

        $articles    = array_filter($posts, fn($p) => $p['post_type'] === 'post' && $p['post_status'] === 'publish');
        $attachments = array_filter($posts, fn($p) => $p['post_type'] === 'attachment');

        $this->command->info('Artículos publicados: ' . count($articles));
        $this->command->info('Adjuntos (imágenes): '  . count($attachments));

        $imageMap = $this->buildImageMap($attachments);

        $imported = 0;
        $skipped  = 0;
        $bar = $this->command->getOutput()->createProgressBar(count($articles));
        $bar->start();

        foreach ($articles as $post) {
            $slug = Str::slug($post['post_name']) ?: Str::slug(Str::limit($post['post_title'], 80));

            if (!$slug || Article::where('slug', $slug)->exists()) {
                $skipped++;
                $bar->advance();
                continue;
            }

            $content = $this->cleanContent($post['post_content']);
            $excerpt = $post['post_excerpt'] !== ''
                ? Str::limit(strip_tags($post['post_excerpt']), 300)
                : $this->extractExcerpt($content);

            // Evitar fechas inválidas (año 0000 o 0009 en algunos registros viejos)
            $date = $post['post_date'];
            if (!$date || str_starts_with($date, '0000') || str_starts_with($date, '000')) {
                $date = now();
            }

            Article::create([
                'title'        => html_entity_decode($post['post_title'], ENT_QUOTES, 'UTF-8'),
                'slug'         => $slug,
                'excerpt'      => $excerpt,
                'content'      => $content,
                'image'        => $imageMap[$post['ID']] ?? null,
                'is_featured'  => false,
                'is_breaking'  => false,
                'status'       => 'published',
                'views'        => 0,
                'category_id'  => $this->inferCategory($post['post_content'], $categoryMap, $defaultCat),
                'author_id'    => $authorMap[$post['post_author']] ?? $authorMap[1],
                'published_at' => $date,
            ]);

            $imported++;
            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("✓ Importados: {$imported}  |  Omitidos (ya existían o sin slug): {$skipped}");
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function seedAuthors(): array
    {
        $map = [];
        foreach ($this->wpAuthors as $wpId => $data) {
            $author = Author::firstOrCreate(
                ['slug' => $data['slug']],
                ['name' => $data['name'], 'email' => $data['email'], 'is_active' => true]
            );
            $map[$wpId] = $author->id;
        }
        return $map;
    }

    private function buildImageMap(array $attachments): array
    {
        $map = [];
        foreach ($attachments as $att) {
            $parentId = (int) $att['post_parent'];
            if ($parentId === 0 || isset($map[$parentId])) continue;
            if (preg_match('/\.(jpe?g|png|gif|webp)$/i', $att['guid'])) {
                $map[$parentId] = $att['guid'];
            }
        }
        return $map;
    }

    private function cleanContent(string $content): string
    {
        // Gutenberg block comments
        $content = preg_replace('/<!--[^>]*-->/', '', $content);

        // [caption ...] → keep inner <img>
        $content = preg_replace_callback(
            '/\[caption[^\]]*\](.*?)\[\/caption\]/s',
            function ($m) {
                preg_match('/<img[^>]+>/i', $m[1], $img);
                return $img[0] ?? '';
            },
            $content
        );

        // Strip remaining shortcodes
        $content = preg_replace('/\[[a-zA-Z][^\]]*\]/', '', $content);
        $content = preg_replace('/\[\/[a-zA-Z][^\]]*\]/', '', $content);

        $content = str_replace("\r\n", "\n", $content);
        $content = preg_replace('/\n{3,}/', "\n\n", $content);

        return trim($content);
    }

    private function extractExcerpt(string $content): string
    {
        if (preg_match('/<em>(.*?)<\/em>/s', $content, $m)) {
            $text = trim(strip_tags($m[1]));
            if (mb_strlen($text) > 30) return Str::limit($text, 300);
        }
        // Clase "noticioso" usada en artículos viejos de YoCiudadano
        if (preg_match('/class=["\']noticioso["\'][^>]*>(.*?)<\/p>/s', $content, $m)) {
            $text = trim(strip_tags($m[1]));
            if (mb_strlen($text) > 30) return Str::limit($text, 300);
        }
        return Str::limit(strip_tags($content), 300);
    }

    private function inferCategory(string $content, array $categoryMap, int $default): int
    {
        foreach ($this->categoryPatterns as $keyword => $slug) {
            if (
                stripos($content, "/seccion/{$keyword}")   !== false ||
                stripos($content, "/categoria/{$keyword}") !== false
            ) {
                return $categoryMap[$slug] ?? $default;
            }
        }
        return $default;
    }

    // ── SQL parser ───────────────────────────────────────────────────────────

    private function parseSqlFile(string $path): array
    {
        $records = [];
        $handle  = fopen($path, 'r');
        $buffer  = '';

        while (!feof($handle)) {
            $line    = fgets($handle);
            $buffer .= $line;

            if (str_ends_with(rtrim($line), ';')) {
                if (stripos($buffer, 'INSERT') !== false && stripos($buffer, 'wp_posts') !== false) {
                    foreach ($this->extractInsertRows($buffer) as $row) {
                        $records[] = $row;
                    }
                }
                $buffer = '';
            }
        }

        fclose($handle);
        return array_filter($records);
    }

    private function extractInsertRows(string $sql): array
    {
        $pos = stripos($sql, 'VALUES');
        if ($pos === false) return [];

        $valuesPart = substr($sql, $pos + 6);
        $rows       = [];
        $current    = '';
        $depth      = 0;
        $inString   = false;
        $escaped    = false;
        $len        = strlen($valuesPart);

        for ($i = 0; $i < $len; $i++) {
            $c = $valuesPart[$i];

            if ($escaped)           { $current .= $c; $escaped = false; continue; }
            if ($c === '\\' && $inString) { $current .= $c; $escaped = true; continue; }
            if ($c === "'" && !$inString) { $inString = true;  $current .= $c; continue; }
            if ($c === "'" && $inString)  { $inString = false; $current .= $c; continue; }

            if (!$inString && $c === '(') {
                $depth++;
                if ($depth === 1) { $current = ''; continue; }
            }
            if (!$inString && $c === ')') {
                $depth--;
                if ($depth === 0) { $rows[] = $this->parseRow($current); $current = ''; continue; }
            }

            if ($depth > 0) $current .= $c;
        }

        return $rows;
    }

    private function parseRow(string $row): array
    {
        $cols = $this->splitValues($row);
        if (count($cols) < 21) return [];

        return [
            'ID'           => (int) trim($cols[0]),
            'post_author'  => (int) trim($cols[1]),
            'post_date'    => $this->unquote($cols[2]),
            'post_content' => $this->unescape($this->unquote($cols[4])),
            'post_title'   => $this->unescape($this->unquote($cols[5])),
            'post_excerpt' => $this->unescape($this->unquote($cols[6])),
            'post_status'  => $this->unquote($cols[7]),
            'post_name'    => $this->unquote($cols[11]),
            'post_parent'  => (int) trim($cols[17]),
            'guid'         => $this->unquote($cols[18]),
            'post_type'    => $this->unquote($cols[20]),
        ];
    }

    private function splitValues(string $row): array
    {
        $values  = [];
        $current = '';
        $inStr   = false;
        $escaped = false;
        $len     = strlen($row);

        for ($i = 0; $i < $len; $i++) {
            $c = $row[$i];

            if ($escaped)          { $current .= $c; $escaped = false; continue; }
            if ($c === '\\' && $inStr) { $current .= $c; $escaped = true; continue; }
            if ($c === "'" && !$inStr) { $inStr = true;  $current .= $c; continue; }
            if ($c === "'" && $inStr)  { $inStr = false; $current .= $c; continue; }

            if ($c === ',' && !$inStr) { $values[] = $current; $current = ''; continue; }

            $current .= $c;
        }

        $values[] = $current;
        return $values;
    }

    private function unquote(string $val): string
    {
        $val = trim($val);
        if ($val === 'NULL') return '';
        if (str_starts_with($val, "'") && str_ends_with($val, "'")) {
            return substr($val, 1, -1);
        }
        return $val;
    }

    private function unescape(string $val): string
    {
        return str_replace(
            ["\'",  "\\\\", "\\n", "\\r", "\\t"],
            ["'",   "\\",   "\n",  "\r",  "\t"],
            $val
        );
    }
}
