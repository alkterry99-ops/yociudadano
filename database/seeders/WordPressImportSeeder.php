<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Support\Str;

class WordPressImportSeeder extends Seeder
{
    // WordPress user ID → author data
    private array $wpAuthors = [
        5  => ['name' => 'Jonathan Álvarez',  'slug' => 'jalvarez',        'email' => 'jonathan@yociudadano.mx'],
        10 => ['name' => 'Abraham Rubio',      'slug' => 'arubio',          'email' => 'abraham@yociudadano.mx'],
        13 => ['name' => 'Elizabeth Ramos',    'slug' => 'elizabeth-ramos', 'email' => 'elizabeth@yociudadano.mx'],
    ];

    // URL keyword → category slug (matches /seccion/{keyword} links inside content)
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
        $sqlFile = database_path('data/wp_posts.sql');

        if (!file_exists($sqlFile)) {
            $this->command->error("Archivo no encontrado: database/data/wp_posts.sql");
            $this->command->line("Coloca el dump de wp_posts en: database/data/wp_posts.sql");
            $this->command->line("Luego ejecuta: php artisan db:seed --class=WordPressImportSeeder");
            return;
        }

        $authorMap   = $this->seedAuthors();
        $categoryMap = Category::pluck('id', 'slug')->toArray();
        $defaultCat  = $categoryMap['sociedad'] ?? Category::first()->id;

        $this->command->info('Leyendo dump de WordPress...');
        $posts = $this->parseSqlFile($sqlFile);
        $this->command->info(count($posts) . ' registros encontrados en wp_posts.');

        $articles    = array_filter($posts, fn($p) => $p['post_type'] === 'post' && $p['post_status'] === 'publish');
        $attachments = array_filter($posts, fn($p) => $p['post_type'] === 'attachment');

        $this->command->info('Artículos publicados: '  . count($articles));
        $this->command->info('Adjuntos (imágenes): '   . count($attachments));

        $imageMap = $this->buildImageMap($attachments);

        $imported = 0;
        $skipped  = 0;

        foreach ($articles as $post) {
            $slug = Str::slug($post['post_name']) ?: Str::slug(Str::limit($post['post_title'], 80));

            if (Article::where('slug', $slug)->exists()) {
                $skipped++;
                continue;
            }

            $content = $this->cleanContent($post['post_content']);
            $excerpt = $post['post_excerpt'] !== ''
                ? Str::limit(strip_tags($post['post_excerpt']), 300)
                : $this->extractExcerpt($content);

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
                'author_id'    => $authorMap[$post['post_author']] ?? $authorMap[0],
                'published_at' => $post['post_date'],
            ]);

            $imported++;
        }

        $this->command->info("✓ Importados: {$imported}  |  Omitidos (ya existían): {$skipped}");
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function seedAuthors(): array
    {
        $map = [];

        $redaccion = Author::firstOrCreate(
            ['slug' => 'redaccion'],
            ['name' => 'Redacción', 'email' => 'redaccion@yociudadano.mx', 'is_active' => true]
        );
        $map[0] = $redaccion->id;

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
            if ($parentId === 0 || isset($map[$parentId])) {
                continue;
            }
            if (preg_match('/\.(jpe?g|png|gif|webp)$/i', $att['guid'])) {
                $map[$parentId] = $att['guid'];
            }
        }
        return $map;
    }

    private function cleanContent(string $content): string
    {
        // [caption ...] → keep only the inner <img>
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

        // Normalise line endings
        $content = str_replace("\r\n", "\n", $content);
        $content = preg_replace('/\n{3,}/', "\n\n", $content);

        return trim($content);
    }

    private function extractExcerpt(string $content): string
    {
        // YoCiudadano articles often open with an <em> lead sentence
        if (preg_match('/<em>(.*?)<\/em>/s', $content, $m)) {
            $text = trim(strip_tags($m[1]));
            if (mb_strlen($text) > 30) {
                return Str::limit($text, 300);
            }
        }
        return Str::limit(strip_tags($content), 300);
    }

    private function inferCategory(string $content, array $categoryMap, int $default): int
    {
        foreach ($this->categoryPatterns as $keyword => $slug) {
            if (
                stripos($content, "/seccion/{$keyword}") !== false ||
                stripos($content, "/categoria/{$keyword}") !== false
            ) {
                return $categoryMap[$slug] ?? $default;
            }
        }
        return $default;
    }

    // ── SQL parser ──────────────────────────────────────────────────────────

    private function parseSqlFile(string $path): array
    {
        $records = [];
        $handle  = fopen($path, 'r');
        $buffer  = '';

        while (!feof($handle)) {
            $line    = fgets($handle);
            $buffer .= $line;

            // Each INSERT statement ends with ";"
            if (str_ends_with(rtrim($line), ';')) {
                if (
                    stripos($buffer, 'INSERT') !== false &&
                    stripos($buffer, 'wp_posts') !== false
                ) {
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

            if ($escaped) {
                $current .= $c;
                $escaped  = false;
                continue;
            }

            if ($c === '\\' && $inString) {
                $current .= $c;
                $escaped  = true;
                continue;
            }

            if ($c === "'" && !$inString) {
                $inString  = true;
                $current  .= $c;
                continue;
            }

            if ($c === "'" && $inString) {
                $inString  = false;
                $current  .= $c;
                continue;
            }

            if (!$inString && $c === '(') {
                $depth++;
                if ($depth === 1) {
                    $current = '';
                    continue;
                }
            }

            if (!$inString && $c === ')') {
                $depth--;
                if ($depth === 0) {
                    $rows[]  = $this->parseRow($current);
                    $current = '';
                    continue;
                }
            }

            if ($depth > 0) {
                $current .= $c;
            }
        }

        return $rows;
    }

    private function parseRow(string $row): array
    {
        // wp_posts column order:
        // 0  ID                    1  post_author       2  post_date
        // 3  post_date_gmt         4  post_content      5  post_title
        // 6  post_excerpt          7  post_status       8  comment_status
        // 9  ping_status           10 post_password     11 post_name
        // 12 to_ping               13 pinged            14 post_modified
        // 15 post_modified_gmt     16 post_content_filtered
        // 17 post_parent           18 guid              19 menu_order
        // 20 post_type             21 post_mime_type    22 comment_count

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

            if ($escaped) {
                $current .= $c;
                $escaped  = false;
                continue;
            }

            if ($c === '\\' && $inStr) {
                $current .= $c;
                $escaped  = true;
                continue;
            }

            if ($c === "'" && !$inStr) {
                $inStr    = true;
                $current .= $c;
                continue;
            }

            if ($c === "'" && $inStr) {
                $inStr    = false;
                $current .= $c;
                continue;
            }

            if ($c === ',' && !$inStr) {
                $values[] = $current;
                $current  = '';
                continue;
            }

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
