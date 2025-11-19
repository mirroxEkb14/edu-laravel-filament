<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Contracts\View\View;

class AuthorController extends Controller
{
    // Display the author's profile along with their published articles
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
