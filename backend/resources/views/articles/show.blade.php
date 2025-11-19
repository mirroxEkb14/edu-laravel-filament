@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <div class="max-w-3xl mx-auto py-8">
        <a href="{{ route('articles.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Back to list</a>

        <h1 class="text-3xl font-bold mt-4 mb-2">{{ $article->title }}</h1>

        <div class="text-sm text-gray-500 mb-4">
            By
            <a href="#" class="underline">
                {{ $article->user?->name ?? 'Unknown author' }}
            </a>
            ·
            {{ $article->created_at->format('d.m.Y H:i') }}
        </div>

        @if ($article->categories->isNotEmpty())
            <div class="mb-4">
                @foreach ($article->categories as $category)
                    <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs mr-1">
                        {{ $category->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="prose max-w-none">
            {!! $article->content !!}
        </div>
    </div>
@endsection
