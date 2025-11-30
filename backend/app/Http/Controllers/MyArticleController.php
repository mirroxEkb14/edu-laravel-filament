<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ArticleRequest;

/**
 * Controller is triggered for '/my-articles' routes.
 */
class MyArticleController extends Controller
{
    // Is triggered for '/my-articles' list
    public function index(): View
    {
        $articles = Article::with('categories')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('my-articles.index', compact('articles'));
    }

    // Is triggered for '/my-articles/create' form
    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('my-articles.create', compact('categories'));
    }

    // Is triggered for '/my-articles' "Create" form submission
    public function store(ArticleRequest  $request): RedirectResponse
    {
        $data = $request->validated();

        $article = new Article();
        $article->title        = $data['title'];
        $article->content      = $data['content'];
        $article->is_published = $data['is_published'] ?? false;
        $article->user_id      = Auth::id();
        $article->save();

        if (!empty($data['categories'])) {
            $article->categories()->sync($data['categories']);
        }

        return redirect()
            ->route('my-articles.index')
            ->with('status', 'Article created.');
    }

    // Is triggered for '/my-articles/{article}/edit' form
    public function edit(Article $article): View
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $selectedCategories = $article->categories()->pluck('categories.id')->toArray();

        return view('my-articles.edit', compact('article', 'categories', 'selectedCategories'));
    }

    // Is triggered for '/my-articles/{article}' "Edit" form submission
    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validated();

        $article->title        = $data['title'];
        $article->content      = $data['content'];
        $article->is_published = $data['is_published'] ?? false;
        $article->save();

        $article->categories()->sync($data['categories'] ?? []);

        return redirect()
            ->route('my-articles.index')
            ->with('status', 'Article updated.');
    }

    // Is triggered for '/my-articles/{article}' deletion ("Delete")
    public function destroy(Article $article): RedirectResponse
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        $article->delete();

        return redirect()
            ->route('my-articles.index')
            ->with('status', 'Article deleted.');
    }
}
