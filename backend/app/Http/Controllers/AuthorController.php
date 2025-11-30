<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Contracts\View\View;

/**
 * Controller is triggered for '/authors/{user}' routes.
 */
class AuthorController extends Controller
{
    // Is triggered for '/authors/{user}' route
    public function show(User $user): View
    {
        $articles = $user->articles()
            ->where('is_published', true)
            ->with(['categories'])
            ->latest()
            ->paginate(10);

        return view('authors.show', compact('user', 'articles'));
    }
}
