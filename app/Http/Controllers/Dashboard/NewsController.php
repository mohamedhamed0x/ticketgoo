<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UploadController;
use App\Http\Requests\Dashboard\NewsRequest;
use App\Models\News;
#[Middleware('auth:admin')]
class NewsController extends Controller
{
    public function index()
    {
        $news = News::all();
        return view('dashboard.news.index', compact('news'));
    }

    public function create()
    {
        $news = new News();
        return view('dashboard.news.create', compact('news'));
    }

    public function store(NewsRequest $request)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        $data['admin_id'] = auth('admin')->id();
        News::create($data);
        toast(__('Added successfully'), 'success');
        return redirect(route('dashboard.news.index'));
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('dashboard.news.edit', compact('news'));
    }

    public function update($id, NewsRequest $request)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = UploadController::uploadImage($request);
            $request->files->remove('image');
        }
        $news = News::findOrFail($id);
        $news->fill($data)->save();
        toast(__('Edited successfully'), 'success');
        return redirect(route('dashboard.news.index'));
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $news->delete();
        toast(__('Deleted successfully'), 'success');
        return redirect(route('dashboard.news.index'));
    }
}
