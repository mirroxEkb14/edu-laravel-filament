<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

/**
 * Controller is triggered when using the search box ('/search?q=...').
 */
class SearchController extends Controller
{
    /**
     * Searches only among published articles (article title, article content, author name, category name).
     * Sorts the results by newest first.
     */
    public function __invoke(Request $request)
    {
        $query = trim((string) $request->get('q', ''));

        $articles = Article::with(['user', 'categories'])
            ->where('is_published', true)
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($sub) use ($query) {
                    $sub->where('title', 'like', '%' . $query . '%')
                        ->orWhere('content', 'like', '%' . $query . '%')
                        ->orWhereHas('user', function ($userQuery) use ($query) {
                            $userQuery->where('name', 'like', '%' . $query . '%');
                        })
                        ->orWhereHas('categories', function ($catQuery) use ($query) {
                            $catQuery->where('name', 'like', '%' . $query . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('search.index', [
            'articles' => $articles,
            'query' => $query,
        ]);
    }
}
