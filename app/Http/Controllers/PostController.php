<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(){
        // Only logged-in users can create/edit/delete
        $this->middleware('auth')->except(['index', 'show']);
    }

    /**
     * List of posts + search
     */
    public function index(Request $request){
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->integer('category');

        $posts = Post::query()
            ->with(['author', 'categories'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('body', 'like', "%{$q}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->whereHas('categories', function ($catQ) use ($categoryId) {
                    $catQ->where('categories.id', $categoryId);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('posts.index', compact('posts', 'q', 'categories', 'categoryId'));
    }

    /**
     * Post creation form
     */
    public function create(){
        $categories = Category::orderBy('name')->get();
        return view('posts.create', compact('categories'));
    }

    /**
     * Saving a new post
     */
    public function store(StorePostRequest $request){
        $post = $request->user()->posts()->create($request->validated());

        // категории (many-to-many)
        $post->categories()->sync($request->input('categories', []));

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Post created successfully!');
    }

    /**
     * Viewing one post
     */
    public function show(Post $post){
        $post->load(['author', 'categories', 'comments.author']);
        return view('posts.show', compact('post'));
    }

    /**
     * Edit form
     */
    public function edit(Post $post){
        $this->authorize('update', $post);

        $categories = Category::orderBy('name')->get();
        $selected = $post->categories()->pluck('categories.id')->toArray();

        return view('posts.edit', compact('post', 'categories', 'selected'));
    }

    /**
     * Post update
     */
    public function update(UpdatePostRequest $request, Post $post){
        $this->authorize('update', $post);

        $post->update($request->validated());
        $post->categories()->sync($request->input('categories', []));

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Post updated successfully!');
    }

    /**
     * Deleting a post
     */
    public function destroy(Post $post){
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('status', 'Post deleted successfully!');
    }
}
