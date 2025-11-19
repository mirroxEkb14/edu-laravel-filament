<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Articles
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('my-articles.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    Create new article
                </a>
            </div>

            @if ($articles->isEmpty())
                <p>You have no articles yet.</p>
            @else
                <table class="min-w-full bg-white shadow-sm rounded-lg overflow-hidden">
                    <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Title</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Published</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Created at</th>
                        <th class="px-4 py-2 text-right text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($articles as $article)
                        <tr class="border-t">
                            <td class="px-4 py-2 text-sm">
                                <a href="{{ route('articles.show', $article) }}" class="text-blue-600 hover:underline">
                                    {{ $article->title }}
                                </a>
                            </td>
                            <td class="px-4 py-2 text-sm">
                                @if($article->is_published)
                                    <span class="text-green-600 font-semibold">Yes</span>
                                @else
                                    <span class="text-gray-500">No</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-600">
                                {{ $article->created_at->format('d.m.Y H:i') }}
                            </td>
                            <td class="px-4 py-2 text-sm text-right space-x-2">
                                <a href="{{ route('my-articles.edit', $article) }}" class="text-blue-600 hover:underline">Edit</a>

                                <form action="{{ route('my-articles.destroy', $article) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:underline"
                                            onclick="return confirm('Delete this article?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
