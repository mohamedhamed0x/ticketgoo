<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsComment;
use Illuminate\Http\Request;

class NewsCommentController extends Controller
{
    public function store(Request $request, News $news)
    {
        $data = $request->validate([
            'comment' => ['required', 'string'],
        ]);

        $data['news_id'] = $news->id;
        $data['name'] = $request->user()->name;
        NewsComment::create($data);

        return back()->with('success', __('Comment submitted and awaiting approval.'));
    }
}
