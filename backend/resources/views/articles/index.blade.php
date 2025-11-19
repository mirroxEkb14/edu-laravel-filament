@extends('layouts.app')

@section('title', 'Articles')

@section('content')
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Articles</h1>

        @if ($articles->isEmpty())
            <p>No published articles yet.</p>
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
                            By
                            <a href="#" class="underline">
                                {{ $article->user?->name ?? 'Unknown author' }}
                            </a>
                            ·
                            {{ $article->created_at->diffForHumans() }}
                        </div>

                        @if ($article->categories->isNotEmpty())
                            <div class="text-sm text-gray-600 mb-2">
                                Categories:
                                @foreach ($article->categories as $category)
                                    <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs mr-1">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <p class="text-gray-800">
                            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 200) }}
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
