<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Event;
use App\Models\Mensual;
use App\Models\Serie;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function home()
    {
        $breaking   = Article::published()->breaking()->latest('published_at')->take(5)->get();
        $featured   = Article::published()->featured()->with(['category', 'author'])->latest('published_at')->first();
        $heroSide   = Article::published()->with(['category', 'author'])->latest('published_at')->skip(1)->take(2)->get();
        $latest     = Article::published()->with(['category', 'author'])->latest('published_at')->skip(3)->take(12)->get();
        $categories = Category::where('is_active', true)->get();
        $events     = Event::upcoming()->take(6)->get();

        return view('portal.home', compact('breaking', 'featured', 'heroSide', 'latest', 'categories', 'events'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = Article::published()
            ->where('category_id', $category->id)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(12);
        $categories = Category::where('is_active', true)->get();
        $popular    = Article::published()
            ->where('category_id', $category->id)
            ->with(['category', 'author'])
            ->orderByDesc('views')
            ->take(5)
            ->get();
        $otherCategories = Category::where('is_active', true)->where('id', '!=', $category->id)->get();

        return view('portal.category', compact('category', 'articles', 'categories', 'popular', 'otherCategories'));
    }

    public function article(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->with(['category', 'author'])->firstOrFail();
        $article->increment('views');

        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(4)
            ->get();

        $categories = Category::where('is_active', true)->get();

        return view('portal.article', compact('article', 'related', 'categories'));
    }

    public function notas(Request $request)
    {
        $query = Article::published()->with(['category', 'author'])->latest('published_at');

        if ($request->filled('categoria')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->categoria));
        }

        if ($request->filled('year')) {
            $query->whereYear('published_at', $request->year);
        }

        if ($request->filled('mes')) {
            $query->whereMonth('published_at', $request->mes);
        }

        $articles   = $query->paginate(18);
        $categories = Category::where('is_active', true)->get();

        // Archivo: conteo por año
        $archiveYears = Article::published()
            ->selectRaw('YEAR(published_at) as year, COUNT(*) as total')
            ->groupByRaw('YEAR(published_at)')
            ->orderByRaw('YEAR(published_at) DESC')
            ->get();

        // Si hay año seleccionado, también los meses de ese año
        $archiveMonths = collect();
        if ($request->filled('year')) {
            $archiveMonths = Article::published()
                ->selectRaw('MONTH(published_at) as month, COUNT(*) as total')
                ->whereYear('published_at', $request->year)
                ->groupByRaw('MONTH(published_at)')
                ->orderByRaw('MONTH(published_at) ASC')
                ->get();
        }

        return view('portal.notas', compact('articles', 'categories', 'archiveYears', 'archiveMonths'));
    }

    public function seriesIndex()
    {
        $series     = Serie::where('is_active', true)->withCount('articles')->orderBy('created_at', 'desc')->get();
        $categories = Category::where('is_active', true)->get();
        return view('portal.series.index', compact('series', 'categories'));
    }

    public function seriesShow(string $slug)
    {
        $serie      = Serie::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $chapters   = $serie->articles()->with(['category', 'author'])->orderBy('article_series.order')->get();
        $categories = Category::where('is_active', true)->get();
        return view('portal.series.show', compact('serie', 'chapters', 'categories'));
    }

    public function mensualIndex()
    {
        $mensuales  = Mensual::where('is_published', true)->orderBy('month', 'desc')->get();
        $categories = Category::where('is_active', true)->get();
        return view('portal.mensual.index', compact('mensuales', 'categories'));
    }

    public function mensualShow(string $slug)
    {
        $mensual    = Mensual::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $mensual->load(['charts', 'notes.category', 'notes.author', 'photos', 'videos', 'downloads']);
        $categories = Category::where('is_active', true)->get();
        return view('portal.mensual.show', compact('mensual', 'categories'));
    }

    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $articles = Article::published()
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('excerpt', 'like', "%{$q}%")
                      ->orWhere('content', 'like', "%{$q}%");
            })
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(10);

        $categories = Category::where('is_active', true)->get();
        $recent     = Article::published()->with(['category', 'author'])->latest('published_at')->take(5)->get();
        $popular    = Article::published()->with(['category', 'author'])->orderByDesc('views')->take(5)->get();

        return view('portal.search', compact('articles', 'q', 'categories', 'recent', 'popular'));
    }
}
