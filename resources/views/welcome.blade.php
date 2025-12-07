<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Note Taker</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
             body { font-family: 'Outfit', sans-serif; }
             /* Hide scrollbar for clean UI */
             .no-scrollbar::-webkit-scrollbar { display: none; }
             .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
    </head>
    <body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col items-center py-10 antialiased" onclick="closeDropdowns(event)">
        <div class="w-full max-w-2xl px-4">
            <div class="flex justify-between items-center mb-10">
                <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent transform hover:scale-105 transition duration-500 cursor-default">Note Taker</h1>
                <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-white text-purple-600 border border-purple-200 rounded-xl hover:bg-purple-50 transition duration-200 text-sm font-medium shadow-sm flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Category
                </a>
            </div>

            <!-- Input Form -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 transform transition hover:scale-[1.01] duration-300 border border-gray-100">
                <form action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="md:col-span-2">
                             <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                             <input type="text" name="title" id="title" class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-purple-500 focus:ring-purple-500 transition duration-200 p-3" placeholder="Note Title" required>
                        </div>
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Categories</label>
                            
                            <!-- Custom Dropdown Trigger -->
                            <div id="dropdown-trigger" onclick="toggleDropdown(event)" class="w-full rounded-xl border border-gray-200 bg-gray-50 p-3 flex justify-between items-center cursor-pointer hover:border-purple-300 transition duration-200">
                                <span id="dropdown-text" class="text-gray-500 truncate text-sm">Select categories...</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            <!-- Custom Dropdown Menu -->
                            <div id="dropdown-menu" class="absolute top-full left-0 w-full bg-white border border-gray-200 rounded-xl shadow-lg mt-2 hidden z-20 max-h-48 overflow-y-auto">
                                @foreach($categories as $category)
                                    <label class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer transition">
                                        <input 
                                            type="checkbox" 
                                            name="categories[]" 
                                            value="{{ $category->id }}" 
                                            data-name="{{ $category->name }}"
                                            onchange="updateDropdownText()"
                                            class="rounded text-purple-600 focus:ring-purple-500 border-gray-300 mr-2 h-4 w-4"
                                        >
                                        <span class="text-sm text-gray-700">{{ $category->name }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <!-- Hidden Validation Error -->
                             @error('categories')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                             @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Note Content</label>
                        <textarea
                            name="content"
                            id="content"
                            rows="3"
                            class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-purple-500 focus:ring-purple-500 transition duration-200 p-4 resize-none shadow-sm focus:shadow-md"
                            placeholder="What's on your mind today?"
                            required
                        ></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium rounded-lg shadow-lg hover:shadow-xl hover:opacity-90 transition duration-300 transform active:scale-95 flex items-center gap-2">
                            <span>Save Note</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Search & Filter -->
            <div class="mb-8">
                <form action="{{ route('notes.index') }}" method="GET" id="filter-form" class="space-y-4">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-purple-500 transition duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 shadow-sm"
                            placeholder="Search notes via title or content..."
                        >
                    </div>
                    
                    <!-- Smart Categories Filter -->
                    <div class="flex flex-wrap gap-2 text-sm">
                        <!-- 'All' Filter Button -->
                        <div
                            onclick="toggleFilter('all')"
                            class="cursor-pointer px-4 py-1.5 rounded-full font-medium transition-all duration-200 border border-gray-200 shadow-sm select-none
                            {{ empty(request('categories')) ? 'bg-purple-600 text-white border-purple-600 shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50' }}"
                        >
                            All
                        </div>

                        <!-- Category Filters -->
                        @foreach($categories as $category)
                            <div 
                                onclick="toggleFilter('{{ $category->id }}')"
                                class="cursor-pointer px-4 py-1.5 rounded-full font-medium transition-all duration-200 border border-gray-200 shadow-sm select-none
                                {{ in_array($category->id, request('categories', [])) ? 'bg-purple-600 text-white border-purple-600 shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50' }}"
                            >
                                {{ $category->name }}
                            </div>
                            <!-- Hidden Input for Form Submission -->
                            <input 
                                type="checkbox" 
                                id="cat-input-{{ $category->id }}"
                                name="categories[]" 
                                value="{{ $category->id }}" 
                                class="hidden"
                                {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}
                            >
                        @endforeach
                    </div>
                </form>
            </div>

            <!-- Note List -->
            <div class="space-y-4">
                @forelse ($notes as $note)
                    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition duration-300 hover:bg-gray-50 group relative">
                        <!-- Actions -->
                        <div class="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition duration-200">
                            <a href="{{ route('notes.edit', $note) }}" class="p-2 bg-gray-100 rounded-lg text-blue-600 hover:bg-blue-50 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                            <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-gray-100 rounded-lg text-red-600 hover:bg-red-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <div class="mb-2">
                             <div class="flex flex-wrap gap-1 mb-2">
                                @foreach($note->categories as $category)
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-purple-100 text-purple-700">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                             </div>
                             <h3 class="text-xl font-bold text-gray-800">{{ $note->title }}</h3>
                        </div>
                        
                        <p class="text-gray-600 whitespace-pre-wrap leading-relaxed">{{ $note->content }}</p>
                        
                        <div class="mt-4 flex justify-between items-center text-xs text-gray-400">
                            <span class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $note->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-xl shadow-sm border border-dashed border-gray-300">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No notes found matching your criteria.</p>
                        <p class="text-gray-400 text-xs">Try clearing filters or adding a new note.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8 px-4">
                {{ $notes->withQueryString()->links() }}
            </div>
        </div>

        <!-- Logic Scripts -->
        <script>
            // --- Dropdown Logic ---
            function toggleDropdown(e) {
                e.stopPropagation();
                document.getElementById('dropdown-menu').classList.toggle('hidden');
            }

            function closeDropdowns(e) {
                // If click is not inside dropdown trigger or menu
                const trigger = document.getElementById('dropdown-trigger');
                const menu = document.getElementById('dropdown-menu');
                if (!trigger.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.add('hidden');
                }
            }

            function updateDropdownText() {
                const checkboxes = document.querySelectorAll('#dropdown-menu input[type="checkbox"]:checked');
                const textSpan = document.getElementById('dropdown-text');
                
                if (checkboxes.length === 0) {
                    textSpan.textContent = "Select categories...";
                    textSpan.classList.add('text-gray-500');
                    textSpan.classList.remove('text-gray-900');
                } else {
                    const names = Array.from(checkboxes).map(cb => cb.getAttribute('data-name'));
                    textSpan.textContent = names.join(', ');
                    textSpan.classList.remove('text-gray-500');
                    textSpan.classList.add('text-gray-900');
                }
            }

            // --- Filter Logic ---
            function toggleFilter(id) {
                const form = document.getElementById('filter-form');
                const allCheckboxes = form.querySelectorAll('input[type="checkbox"]');
                
                if (id === 'all') {
                    // Deselect all categories
                    allCheckboxes.forEach(cb => cb.checked = false);
                } else {
                    // Toggle clicked category
                    const input = document.getElementById('cat-input-' + id);
                    input.checked = !input.checked;
                    
                    // If no categories selected, we effectively revert to 'all' (handled by controller seeing empty array)
                }

                form.submit();
            }
        </script>
    </body>
</html>