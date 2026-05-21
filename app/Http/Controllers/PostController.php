<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Services\FileService;
use App\Http\Requests\StorePostWithAttachmentsRequest;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(
            'category',
            'author',
            'attachments'
        )->get();

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('posts.create', compact('categories', 'tags'));
    }

    public function store(
        StorePostWithAttachmentsRequest $request
    )
    {
        $post = auth()->user()->posts()->create([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
        ]);

        if ($request->hasFile('attachments')) {

            $fileService = new FileService();

            foreach (
                $request->file('attachments')
                as $file
            ) {

                $fileService->storeAttachment(
                    $file,
                    $post->id
                );
            }
        }

        return redirect()
            ->route('posts.show', $post);
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        $categories = Category::all();
        $tags = Tag::all();

        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(StorePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'published_at' => $request->published_at,
        ]);

        $post->tags()->sync($request->tags);

        return redirect()->route('posts.index')
            ->with('success', 'Post actualizado');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post eliminado');
    }
}