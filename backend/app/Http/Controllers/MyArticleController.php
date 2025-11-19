<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MyArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with('categories')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('my-articles.index', compact('articles'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('my-articles.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'is_published'=> ['nullable', 'boolean'],
            'categories'  => ['array'],
            'categories.*'=> ['integer', 'exists:categories,id'],
        ]);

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

    public function edit(Article $article): View
    {
        // ensure the article belongs to the authenticated user
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $selectedCategories = $article->categories()->pluck('categories.id')->toArray();

        return view('my-articles.edit', compact('article', 'categories', 'selectedCategories'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        if ($article->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'is_published'=> ['nullable', 'boolean'],
            'categories'  => ['array'],
            'categories.*'=> ['integer', 'exists:categories,id'],
        ]);

        $article->title        = $data['title'];
        $article->content      = $data['content'];
        $article->is_published = $data['is_published'] ?? false;
        $article->save();

        $article->categories()->sync($data['categories'] ?? []);

        return redirect()
            ->route('my-articles.index')
            ->with('status', 'Article updated.');
    }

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
