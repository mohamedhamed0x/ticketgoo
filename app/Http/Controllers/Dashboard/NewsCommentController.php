<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsComment;
use Illuminate\Http\Request;

class NewsCommentController extends Controller
{
    public function index()
    {
        $comments = NewsComment::pending()->with('news')->latest()->paginate(20);
        return view('dashboard.comments.index', compact('comments'));
    }

    public function show(News $news)
    {
        $comments = $news->comments()->latest()->paginate(20);
        return view('dashboard.comments.news', compact('news', 'comments'));
    }

    public function approve(NewsComment $comment)
    {
        $comment->update(['status' => 'approved']);
        return back();
    }

    public function reject(NewsComment $comment)
    {
        $comment->update(['status' => 'rejected']);
        return back();
    }
}
