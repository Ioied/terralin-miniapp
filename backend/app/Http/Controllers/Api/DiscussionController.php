<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Discussion;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Discussion::with(['news', 'user', 'posts.user']);

        if ($request->has('news_id')) {
            $query->where('news_id', $request->news_id);
        }

        $discussions = $query->latest()->paginate(20);

        return response()->json($discussions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'news_id' => 'required|exists:news,id',
            'title' => 'nullable|string|max:255',
        ]);

        $discussion = Discussion::create([
            'news_id' => $request->news_id,
            'user_id' => $request->user()->id,
            'title' => $request->title,
        ]);

        return response()->json($discussion->load(['news', 'user']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $discussion = Discussion::with(['news', 'user', 'posts.user'])
            ->findOrFail($id);

        return response()->json($discussion);
    }
}
