<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-4">Search</h1>

        <form action="{{ route('search') }}" method="GET" class="mb-6">
            <div class="flex gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ old('q', $query) }}"
                    placeholder="Search articles, authors, categories..."
                    class="flex-1 border border-gray-300 rounded-md px-3 py-2"
                >
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
                >
                    Search
                </button>
            </div>
        </form>

        @if($query === '')
            <p class="text-gray-600">
                Enter a keyword to search across articles, authors and categories.
            </p>
        @elseif($articles->isEmpty())
            <p class="text-gray-600">
                No results found for "<span class="font-semibold">{{ $query }}</span>".
            </p>
        @else
            <p class="text-gray-600 mb-4">
                Found {{ $articles->total() }} result(s) for
                "<span class="font-semibold">{{ $query }}</span>".
            </p>

            @foreach($articles as $article)
                <div class="bg-white p-4 mb-4 rounded shadow">
                    <a href="{{ route('articles.show', $article) }}" class="text-xl font-semibold">
                        {{ $article->title }}
                    </a>

                    <div class="text-sm text-gray-500 mt-1">
                        by
                        <a href="{{ route('author.show', $article->user) }}"
                           class="underline hover:text-gray-700">
                            {{ $article->user->name }}
                        </a>
                        · {{ $article->created_at->diffForHumans() }}
                    </div>

                    @if($article->categories->count())
                        <div class="mt-2 text-sm">
                            @foreach($article->categories as $category)
                                <span class="inline-block px-2 py-1 bg-gray-100 rounded mr-1">
                                    {{ $category->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <p class="mt-3 text-gray-700">
                        {{ \Illuminate\Support\Str::limit($article->content, 200) }}
                    </p>
                </div>
            @endforeach

            <div class="mt-4">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
