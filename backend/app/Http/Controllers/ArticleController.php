<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Contracts\View\View;

/**
 * Controller is triggered for '/articles' routes.
 */
class ArticleController extends Controller
{
   
    // Is triggered for '/articles' route
    public function index(): View
    {
        $articles = Article::query()
            ->where('is_published', true)
            ->with(['user', 'categories'])
            ->latest()
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }

    // Is triggered for '/articles/{article}' route
    public function show(Article $article): View
    {
        if (! $article->is_published) {
            abort(404);
        }
        $article->load(['user', 'categories']);
        return view('articles.show', compact('article'));
    }
}
