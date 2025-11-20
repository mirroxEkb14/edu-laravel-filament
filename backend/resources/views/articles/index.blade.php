<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Articles
        </h2>
    </x-slot>

    <form action="{{ route('search') }}" method="GET" class="mb-6">
        <div class="flex gap-2">
            <input
                type="text"
                name="q"
                placeholder="Search articles..."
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

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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
                                @if ($article->user)
                                    <a href="{{ route('author.show', $article->user) }}" class="underline">
                                        {{ $article->user->name }}
                                    </a>
                                @else
                                    Unknown author
                                @endif
                                · {{ $article->created_at->diffForHumans() }}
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

                            <div class="text-gray-800">
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 200) }}
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
