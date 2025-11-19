<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Article
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('my-articles.update', $article) }}" class="bg-white p-6 rounded-lg shadow-sm space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('title')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Content</label>
                    <textarea name="content" rows="8"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('content', $article->content) }}</textarea>
                    @error('content')
                        <div class="text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categories</label>
                    <div class="space-y-1">
                        @foreach($categories as $category)
                            <label class="inline-flex items-center space-x-1">
                                <input type="checkbox" name="categories[]"
                                       value="{{ $category->id }}"
                                       @checked(in_array($category->id, old('categories', $selectedCategories)))>
                                <span>{{ $category->name }}</span>
                            </label><br>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center space-x-1">
                    <input type="checkbox" name="is_published" value="1"
                           @checked(old('is_published', $article->is_published))>
                    <span class="text-sm text-gray-700">Published</span>
                </div>

                <div class="flex justify-end items-center space-x-1">
                    <a href="{{ route('my-articles.index') }}" class="text-gray-600 hover:underline">
                        Cancel
                    </a>

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
