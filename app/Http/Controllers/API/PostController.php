<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // List posts (paginated)
    public function index()
    {
        $posts = Post::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return response()->json([
            'success' => true,
            'data' => PostResource::collection($posts)->response()->getData(true),
            'message' => 'Posts retrieved'
        ]);
    }

    // Show single post
    public function show($id)
    {
        $post = Post::with('user')->find($id);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new PostResource($post),
            'message' => 'Post retrieved'
        ]);
    }

    // Create
    public function store(PostRequest $request)
    {
        $user = $request->user();

        $post = $user->posts()->create($request->validated());

        return response()->json([
            'success' => true,
            'data' => new PostResource($post->load('user')),
            'message' => 'Post created'
        ], 201);
    }

    // Update
    public function update(PostRequest $request, $id)
    {
        $user = $request->user();
        $post = Post::find($id);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }

        // authorization: only owner can update
        if ($post->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        $post->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => new PostResource($post->fresh()->load('user')),
            'message' => 'Post updated'
        ]);
    }

    // Delete
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $post = Post::find($id);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found'
            ], 404);
        }

        if ($post->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden'
            ], 403);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted'
        ]);
    }
}
