<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-6">
        @if (session('status'))
            <div class="p-3 rounded bg-green-50 border border-green-200 text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="p-6 border rounded bg-white space-y-3">
            <h1 class="text-2xl font-semibold">{{ $post->title }}</h1>
            <div class="text-sm text-gray-600">
                By {{ $post->author->name }} • {{ $post->created_at->toDayDateTimeString() }}
            </div>

            @if ($post->categories->count())
                <div class="flex flex-wrap gap-2">
                    @foreach ($post->categories as $cat)
                        <span class="text-xs px-2 py-1 rounded bg-gray-100 border">
                            {{ $cat->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            <p class="whitespace-pre-line">{{ $post->body }}</p>

            @can('update', $post)
                <div class="flex gap-2 pt-2">
                    <a class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300"
                       href="{{ route('posts.edit', $post) }}">Edit</a>

                    <form method="POST" action="{{ route('posts.destroy', $post) }}">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-500"
                                onclick="return confirm('Delete this post?')">
                            Delete
                        </button>
                    </form>
                </div>
            @endcan
        </div>

        <div class="p-6 border rounded bg-white space-y-4">
            <h2 class="text-xl font-semibold">Comments</h2>

            @auth
                <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-2">
                    @csrf
                    <textarea name="body" class="w-full border rounded px-3 py-2" rows="3"
                              placeholder="Write a comment...">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <button class="px-4 py-2 rounded bg-gray-900 text-white hover:bg-gray-800">
                        Post Comment
                    </button>
                </form>
            @else
                <p class="text-gray-600">
                    You must <a class="underline" href="{{ route('login') }}">log in</a> to comment.
                </p>
            @endauth

            <div class="space-y-3">
                @forelse ($post->comments as $comment)
                    <div class="p-3 border rounded">
                        <div class="text-sm text-gray-600 flex items-center justify-between">
                            <span>
                                {{ $comment->author->name }} • {{ $comment->created_at->toDayDateTimeString() }}
                            </span>

                            @can('delete', $comment)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-sm text-red-600 hover:underline"
                                            onclick="return confirm('Delete this comment?')">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </div>

                        <p class="mt-2 whitespace-pre-line">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-gray-600">No comments yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
