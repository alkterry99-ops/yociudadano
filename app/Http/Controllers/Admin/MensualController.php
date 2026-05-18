<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mensual;
use App\Models\MensualChart;
use App\Models\MensualMedia;
use App\Models\MensualDownload;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MensualController extends Controller
{
    public function index()
    {
        $mensuales = Mensual::withCount(['charts', 'notes', 'media', 'downloads'])
                            ->orderBy('month', 'desc')->get();
        return view('admin.mensual.index', compact('mensuales'));
    }

    public function create()
    {
        $articles = Article::published()->with('category')->orderBy('published_at', 'desc')->get();
        return view('admin.mensual.create', compact('articles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string|max:2000',
            'month'         => 'required|date',
            'cover_image'   => 'nullable|file|mimes:jpeg,jpg,png,gif,webp,bmp|max:10240',
            'is_published'  => 'boolean',
            'podcast_title' => 'nullable|string|max:255',
            'podcast_file'  => 'nullable|file|mimes:mp3,m4a,ogg,wav|max:102400',
        ]);

        // Upload files BEFORE the transaction (can't roll back disk writes)
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('mensual', 'public');
            if ($path) $data['cover_image'] = $path;
        }
        if ($request->hasFile('podcast_file')) {
            $path = $request->file('podcast_file')->store('mensual/podcasts', 'public');
            if ($path) $data['podcast_file'] = $path;
        }

        $data['slug']         = Str::slug($data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['month']        = date('Y-m-01', strtotime($data['month']));

        if ($data['is_published']) {
            $data['published_at'] = now();
        }

        $mensual = DB::transaction(function () use ($data, $request) {
            $mensual = Mensual::create($data);
            $this->saveBlocks($request, $mensual);
            return $mensual;
        });

        return redirect()->route('admin.mensual.edit', $mensual)->with('success', 'La Mensual creada correctamente.');
    }

    public function edit(Mensual $mensual)
    {
        $mensual->load(['charts', 'notes.category', 'media', 'downloads']);
        $articles = Article::published()->with('category')->orderBy('published_at', 'desc')->get();
        return view('admin.mensual.edit', compact('mensual', 'articles'));
    }

    public function update(Request $request, Mensual $mensual)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string|max:2000',
            'month'         => 'required|date',
            'cover_image'   => 'nullable|file|mimes:jpeg,jpg,png,gif,webp,bmp|max:10240',
            'is_published'  => 'boolean',
            'podcast_title' => 'nullable|string|max:255',
            'podcast_file'  => 'nullable|file|mimes:mp3,m4a,ogg,wav|max:102400',
        ]);

        // Upload files BEFORE the transaction (can't roll back disk writes)
        // Only update the column when a new file is actually uploaded; otherwise keep existing.
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('mensual', 'public');
            if ($path) $data['cover_image'] = $path;
            else unset($data['cover_image']);
        } else {
            unset($data['cover_image']); // no new file → preserve existing DB value
        }
        if ($request->hasFile('podcast_file')) {
            $path = $request->file('podcast_file')->store('mensual/podcasts', 'public');
            if ($path) $data['podcast_file'] = $path;
            else unset($data['podcast_file']);
        } else {
            unset($data['podcast_file']); // no new file → preserve existing DB value
        }

        $data['is_published'] = $request->boolean('is_published');
        $data['month']        = date('Y-m-01', strtotime($data['month']));

        if ($data['is_published'] && !$mensual->published_at) {
            $data['published_at'] = now();
        }

        DB::transaction(function () use ($data, $request, $mensual) {
            $mensual->update($data);
            $this->saveBlocks($request, $mensual, isUpdate: true);
        });

        return redirect()->route('admin.mensual.edit', $mensual)->with('success', 'Cambios guardados.');
    }

    public function destroy(Mensual $mensual)
    {
        $mensual->delete();
        return redirect()->route('admin.mensual.index')->with('success', 'Edición eliminada.');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────────

    private function saveBlocks(Request $request, Mensual $mensual, bool $isUpdate = false): void
    {
        // ── Charts ────────────────────────────────────────────────────────────
        if ($isUpdate) $mensual->charts()->delete();

        foreach ($request->input('charts', []) as $i => $chart) {
            if (empty($chart['title'])) continue;
            // Support both row-table format (row_labels[]/row_values[]) and legacy comma-separated
            if (!empty($chart['row_labels'])) {
                $labels = array_values(array_filter(array_map('trim', (array)$chart['row_labels'])));
                $values = array_values(array_map('floatval', (array)($chart['row_values'] ?? [])));
            } else {
                $labels = array_values(array_filter(array_map('trim', explode(',', $chart['labels'] ?? ''))));
                $values = array_values(array_map('floatval', array_filter(array_map('trim', explode(',', $chart['values'] ?? '')))));
            }
            $datasets = [[
                'label'  => $chart['dataset_label'] ?? $chart['title'],
                'values' => $values,
                'color'  => $chart['color'] ?? '#E85D04',
            ]];
            MensualChart::create([
                'mensual_id' => $mensual->id,
                'title'      => $chart['title'],
                'chart_type' => $chart['type'] ?? 'bar',
                'labels'     => array_values($labels),
                'datasets'   => $datasets,
                'order'      => $i,
            ]);
        }

        // ── Notes ─────────────────────────────────────────────────────────────
        if ($isUpdate) $mensual->notes()->detach();

        $articleIds = array_filter((array) $request->input('article_ids', []));
        $sync = [];
        foreach (array_values($articleIds) as $order => $id) {
            $sync[(int)$id] = ['order' => $order];
        }
        if ($sync) $mensual->notes()->sync($sync);

        // ── Photos ────────────────────────────────────────────────────────────
        if ($isUpdate) {
            $keepIds = array_filter((array) $request->input('keep_photos', []));
            if ($keepIds) {
                $mensual->photos()->whereNotIn('id', $keepIds)->delete();
            } else {
                $mensual->photos()->delete();
            }
        }

        if ($request->hasFile('photos')) {
            $existingCount = $mensual->photos()->count();
            foreach ($request->file('photos') as $i => $file) {
                $path = $file->store('mensual/photos', 'public');
                MensualMedia::create([
                    'mensual_id' => $mensual->id,
                    'type'       => 'photo',
                    'file'       => $path,
                    'caption'    => $request->input("photo_captions.$i", ''),
                    'order'      => $existingCount + $i,
                ]);
            }
        }

        // ── Videos ───────────────────────────────────────────────────────────
        if ($isUpdate) $mensual->videos()->delete();

        foreach ($request->input('videos', []) as $i => $video) {
            if (empty($video['url'])) continue;
            MensualMedia::create([
                'mensual_id' => $mensual->id,
                'type'       => 'video',
                'url'        => $video['url'],
                'title'      => $video['title'] ?? '',
                'order'      => $i,
            ]);
        }

        // ── Downloads ─────────────────────────────────────────────────────────
        if ($isUpdate) $mensual->downloads()->delete();

        foreach ($request->input('downloads', []) as $i => $dl) {
            if (empty($dl['label'])) continue;
            $filePath = null;
            if ($request->hasFile("download_files.$i")) {
                $filePath = $request->file("download_files.$i")->store('mensual/downloads', 'public');
            }
            MensualDownload::create([
                'mensual_id' => $mensual->id,
                'label'      => $dl['label'],
                'url'        => $filePath ? null : ($dl['url'] ?? null),
                'file'       => $filePath,
                'icon'       => $dl['icon'] ?? 'link',
                'order'      => $i,
            ]);
        }
    }
}
