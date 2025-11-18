<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with(['discussion', 'user']);

        if ($request->has('discussion_id')) {
            $query->where('discussion_id', $request->discussion_id);
        }

        $posts = $query->latest()->paginate(50);

        return response()->json($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'discussion_id' => 'required|exists:discussions,id',
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'discussion_id' => $request->discussion_id,
            'user_id' => $request->user()->id,
            'content' => $request->content,
        ]);

        return response()->json($post->load(['discussion', 'user']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::with(['discussion', 'user'])->findOrFail($id);

        return response()->json($post);
    }
}
