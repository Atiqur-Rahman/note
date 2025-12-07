<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Note - Note Taker</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>body { font-family: 'Outfit', sans-serif; }</style>
    </head>
    <body class="bg-gray-50 text-gray-900 min-h-screen flex items-center justify-center py-10 antialiased">
        <div class="w-full max-w-lg px-4">
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">Edit Note</h1>
                
                <form action="{{ route('notes.update', $note) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $note->title) }}"
                            class="block w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:border-purple-500 focus:ring-purple-500 transition duration-200"
                            placeholder="Note Title"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Categories (Select at least one)</label>
                        <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2 border border-gray-200 rounded-xl bg-gray-50">
                            @foreach ($categories as $category)
                                <label class="flex items-center space-x-2 cursor-pointer p-2 hover:bg-gray-100 rounded-lg transition">
                                    <input
                                        type="checkbox" 
                                        name="categories[]" 
                                        value="{{ $category->id }}"
                                        class="rounded text-purple-600 focus:ring-purple-500 border-gray-300"
                                        {{ in_array($category->id, old('categories', $note->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                                    >
                                    <span class="text-sm text-gray-700">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('categories')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                        <textarea
                            name="content"
                            id="content"
                            rows="6"
                            class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-purple-500 focus:ring-purple-500 transition duration-200 p-4 resize-none"
                            placeholder="What's on your mind?"
                            required
                        >{{ old('content', $note->content) }}</textarea>
                    </div>
                    
                    <div class="flex gap-4">
                        <a href="{{ route('notes.index') }}" class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 font-medium rounded-xl text-center hover:bg-gray-200 transition duration-200">Cancel</a>
                        <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-xl shadow-lg hover:shadow-xl hover:opacity-90 transition duration-300 transform active:scale-95">
                            Update Note
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>