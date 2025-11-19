@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <div class="max-w-4xl mx-auto py-8">

        <h1 class="text-2xl font-bold mb-4">
            Articles by {{ $user->name }}
        </h1>

        @if ($articles->isEmpty())
            <p>This author has no published articles.</p>
        @else
            <div class="space-y-6">
                @foreach ($articles as $article)
                    <article class="border rounded-lg p-4 bg-white shadow-sm">
                        <h2 class="text-xl font-semibold mb-2">
                            <a href="{{ route('articles.show', $article) }}" class="text-blue-600 hover:underline">
                                {{ $article->title }}
                            </a>
                        </h2>

                        <div class="text-sm text-gray-500 mb-2">
                            {{ $article->created_at->diffForHumans() }}
                        </div>

                        <p class="text-gray-800">
                            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 300) }}
                        </p>
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
@endsection
