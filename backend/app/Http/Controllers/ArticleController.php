<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    /**
     * List of published articles. Ordered by latest first (created_at desc)
     */
    public function index(): View
    {
        $articles = Article::query()
            ->where('is_published', true)
            ->with(['user', 'categories'])
            ->latest()
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }

    /**
     * View a single published article. Returns 404 if the article is not published.
     */
    public function show(Article $article): View
    {
        if (! $article->is_published) {
            abort(404);
        }
        $article->load(['user', 'categories']);
        return view('articles.show', compact('article'));
    }
}
