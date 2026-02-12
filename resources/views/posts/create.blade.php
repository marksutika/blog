<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 space-y-6">
        <h1 class="text-2xl font-semibold">Create Post</h1>

        <form method="POST" action="{{ route('posts.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium">Title</label>
                <input name="title" value="{{ old('title') }}" class="w-full border rounded px-3 py-2" />
                @error('title') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Body</label>
                <textarea name="body" rows="8" class="w-full border rounded px-3 py-2">{{ old('body') }}</textarea>
                @error('body') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Categories</label>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    @foreach ($categories as $cat)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}"
                                   @checked(in_array($cat->id, old('categories', []))) />
                            <span>{{ $cat->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('categories') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button class="px-4 py-2 rounded bg-gray-900 text-white hover:bg-gray-800">
                Save
            </button>
        </form>
    </div>
</x-app-layout>
