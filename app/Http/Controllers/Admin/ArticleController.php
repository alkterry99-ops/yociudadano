<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Author;
use App\Models\Serie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $q          = trim($request->get('q', ''));
        $estado     = $request->get('estado', '');
        $catId      = $request->get('categoria_id', '');
        $autorId    = $request->get('autor_id', '');
        $perPage    = in_array((int) $request->get('per_page'), [15, 25, 50, 100])
                        ? (int) $request->get('per_page') : 15;
        $sort       = in_array($request->get('sort'), ['title', 'published_at', 'status', 'category_id', 'author_id'])
                        ? $request->get('sort') : 'published_at';
        $dir        = $request->get('dir') === 'asc' ? 'asc' : 'desc';

        $articles = Article::with(['category', 'author'])
            ->when($q,       fn($qr) => $qr->where('title', 'like', "%{$q}%"))
            ->when($catId,   fn($qr) => $qr->where('category_id', $catId))
            ->when($autorId, fn($qr) => $qr->where('author_id', $autorId))
            ->when($estado === 'publicada',  fn($qr) =>
                $qr->where('status', 'published')
                   ->where(fn($s) => $s->whereNull('published_at')->orWhere('published_at', '<=', now()))
            )
            ->when($estado === 'programada', fn($qr) =>
                $qr->where('status', 'published')->where('published_at', '>', now())
            )
            ->when($estado === 'borrador',   fn($qr) => $qr->where('status', 'draft'))
            ->orderBy($sort, $dir)
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $authors    = Author::orderBy('name')->get();

        return view('admin.articles.index', compact(
            'articles', 'categories', 'authors',
            'q', 'estado', 'catId', 'autorId', 'sort', 'dir', 'perPage'
        ));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $authors    = Author::where('is_active', true)->get();
        $series     = Serie::where('is_active', true)->orderBy('title')->get();
        return view('admin.articles.create', compact('categories', 'authors', 'series'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'excerpt'     => 'nullable|string|max:500',
            'content'     => 'required|string',
            'image'       => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'is_breaking' => 'boolean',
            'status'      => 'required|in:draft,published',
            'category_id' => 'required|exists:categories,id',
            'author_id'   => 'required|exists:authors,id',
            'published_at'=> 'nullable|date',
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_breaking'] = $request->boolean('is_breaking');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $article = Article::create($data);

        if ($request->filled('serie_id')) {
            $article->series()->sync([(int)$request->serie_id => ['order' => (int)$request->input('serie_order', 1)]]);
        }

        return redirect()->route('admin.articulos.index')->with('success', 'Nota publicada correctamente.');
    }

    public function edit(Article $articulo)
    {
        $articulo->load('series');
        $categories = Category::where('is_active', true)->get();
        $authors    = Author::where('is_active', true)->get();
        $series     = Serie::where('is_active', true)->orderBy('title')->get();
        return view('admin.articles.edit', compact('articulo', 'categories', 'authors', 'series'));
    }

    public function update(Request $request, Article $articulo)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'excerpt'     => 'nullable|string|max:500',
            'content'     => 'required|string',
            'image'       => 'nullable|image|max:2048',
            'is_featured' => 'boolean',
            'is_breaking' => 'boolean',
            'status'      => 'required|in:draft,published',
            'category_id' => 'required|exists:categories,id',
            'author_id'   => 'required|exists:authors,id',
            'published_at'=> 'nullable|date',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_breaking'] = $request->boolean('is_breaking');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        if ($data['status'] === 'published' && empty($articulo->published_at)) {
            $data['published_at'] = now();
        }

        $articulo->update($data);

        if ($request->filled('serie_id')) {
            $articulo->series()->sync([(int)$request->serie_id => ['order' => (int)$request->input('serie_order', 1)]]);
        } else {
            $articulo->series()->detach();
        }

        return redirect()->route('admin.articulos.index')->with('success', 'Nota actualizada correctamente.');
    }

    public function destroy(Article $articulo)
    {
        $articulo->delete();
        return redirect()->route('admin.articulos.index')->with('success', 'Nota eliminada.');
    }
}
