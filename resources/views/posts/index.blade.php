<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-6">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold">Blog Posts</h1>

            @auth
                <a href="{{ route('posts.create') }}"
                   class="px-4 py-2 rounded bg-gray-900 text-white hover:bg-gray-800">
                    New Post
                </a>
            @endauth
        </div>

        <form method="GET" action="{{ route('posts.index') }}" class="flex items-center gap-2">
            <input name="q" value="{{ $q }}"
                class="w-full border rounded px-3 py-2"
                placeholder="Search title or body..." />

            <select name="category" class="w-96 border rounded px-8 py-2 pr-10 whitespace-nowrap">
                <option value="">All categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <button class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">
                Search
            </button>

            @if($q !== '' || $categoryId)
                <a href="{{ route('posts.index') }}" class="px-4 py-2 rounded bg-gray-100 hover:bg-gray-200 text-center">
                    Reset
                </a>
            @endif
        </form>


        @if (session('status'))
            <div class="p-3 rounded bg-green-50 border border-green-200 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($posts as $post)
                <div class="p-4 border rounded bg-white">
                    <a href="{{ route('posts.show', $post) }}" class="text-xl font-semibold hover:underline">
                        {{ $post->title }}
                    </a>

                    <div class="mt-1 text-sm text-gray-600">
                        By {{ $post->author->name }} • {{ $post->created_at->toDayDateTimeString() }}
                    </div>

                    @if ($post->categories->count())
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($post->categories as $cat)
                                <span class="text-xs px-2 py-1 rounded bg-gray-100 border">
                                    {{ $cat->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <p class="mt-3 text-gray-800">
                        {{ \Illuminate\Support\Str::limit($post->body, 180) }}
                    </p>
                </div>
            @empty
                <p class="text-gray-600">No posts found.</p>
            @endforelse
        </div>

        <div>
            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>
