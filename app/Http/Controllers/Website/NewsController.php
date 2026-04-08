<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GameType;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $gameTypes = GameType::all();

        $searchTerm = trim((string) $request->query('q', ''));

        $newsQuery = News::with('admin')->latest();

        if ($searchTerm !== '') {
            $newsQuery->where(function ($query) use ($searchTerm) {
                $query->where('title->en', 'like', "%{$searchTerm}%")
                    ->orWhere('title->ar', 'like', "%{$searchTerm}%")
                    ->orWhere('description->en', 'like', "%{$searchTerm}%")
                    ->orWhere('description->ar', 'like', "%{$searchTerm}%")
                    ->orWhere('title', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $news = $newsQuery->paginate(9)->withQueryString();

        return view('website.news', compact('news', 'gameTypes', 'searchTerm'));
    }

    public function show(News $news)
    {
        $gameTypes = GameType::all();
        $news->load(['admin', 'comments' => fn($q) => $q->where('status', 'approved')->latest()]);
        return view('website.article-details', compact('news', 'gameTypes'));
    }
}

