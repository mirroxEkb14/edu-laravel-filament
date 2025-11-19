<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $article->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('articles.index') }}" class="text-sm text-blue-600 hover:underline">
                &larr; Back to list
            </a>

            <div class="mt-4 text-sm text-gray-500 mb-4">
                By
                @if ($article->user)
                    <a href="{{ route('author.show', $article->user) }}" class="underline">
                        {{ $article->user->name }}
                    </a>
                @else
                    Unknown author
                @endif
                · {{ $article->created_at->format('d.m.Y H:i') }}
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

            <div class="bg-white p-4 rounded-lg shadow-sm prose max-w-none">
                {!! $article->content !!}
            </div>
        </div>
    </div>
</x-app-layout>
