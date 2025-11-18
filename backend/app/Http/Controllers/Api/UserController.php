<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function profile(Request $request)
    {
        $user = $request->user()->load(['country', 'city', 'district', 'discussions', 'posts']);
        
        return response()->json($user);
    }
}
