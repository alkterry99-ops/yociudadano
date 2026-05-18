<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Serie;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SerieController extends Controller
{
    public function index()
    {
        $series = Serie::withCount('articles')->orderBy('created_at', 'desc')->get();
        return view('admin.series.index', compact('series'));
    }

    public function create()
    {
        return view('admin.series.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
        ]);

        $data['slug']      = Str::slug($data['title']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('series', 'public');
        }

        Serie::create($data);

        return redirect()->route('admin.series.index')->with('success', 'Serie creada correctamente.');
    }

    public function edit(Serie $series)
    {
        $series->load(['articles' => fn($q) => $q->orderBy('article_series.order')]);
        $allArticles = Article::with('category')->orderBy('title')->get();
        return view('admin.series.edit', compact('series', 'allArticles'));
    }

    public function update(Request $request, Serie $series)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('series', 'public');
        }

        $series->update($data);

        // Sync articles with order
        $articlesInput = $request->input('articles', []);
        $sync = [];
        foreach ($articlesInput as $articleId => $order) {
            if ($articleId) {
                $sync[(int)$articleId] = ['order' => (int)$order];
            }
        }
        $series->articles()->sync($sync);

        return redirect()->route('admin.series.edit', $series)->with('success', 'Serie actualizada.');
    }

    public function destroy(Serie $series)
    {
        $series->delete();
        return redirect()->route('admin.series.index')->with('success', 'Serie eliminada.');
    }
}
