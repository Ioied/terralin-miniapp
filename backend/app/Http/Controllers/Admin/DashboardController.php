<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\User;
use App\Models\Event;
use App\Models\Discussion;
use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $stats = [
            'users' => User::count(),
            'news' => News::count(),
            'events' => Event::count(),
            'discussions' => Discussion::count(),
            'posts' => Post::count(),
        ];

        $recentNews = News::with(['country', 'city'])->latest()->take(10)->get();
        $recentUsers = User::with(['country'])->latest()->take(10)->get();
        $popularTopics = $this->getPopularTopics();

        return view('admin.dashboard', compact('stats', 'recentNews', 'recentUsers', 'popularTopics'));
    }

    private function getPopularTopics()
    {
        // Простая аналитика популярных тем из обсуждений
        return Discussion::with('news')
            ->selectRaw('news_id, count(*) as count')
            ->groupBy('news_id')
            ->orderBy('count', 'desc')
            ->take(10)
            ->get()
            ->map(function ($item) {
                return [
                    'news' => $item->news,
                    'discussions_count' => $item->count,
                ];
            });
    }
}
