<?php

namespace App\Http\Controllers\Dashboard;


use App\Http\Controllers\Controller;

use App\Http\Requests\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\Request;
#[Middleware('auth:admin')]

class FaqController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $faqs = Faq::paginate(10);
        return view('dashboard.faqs.index', compact('faqs'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $faq=new Faq();
        return view('dashboard.faqs.create',compact('faq'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(FaqRequest $request)
    {
        $requests=$request->all();
        $faq = Faq::create($requests);
        toast(__('Added successfully'),'success');
        return redirect(route('dashboard.faqs.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $faq = Faq::findOrFail($id);
        return view('dashboard.faqs.show',compact('faq'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        return view('dashboard.faqs.edit',compact('faq'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id,FaqRequest $request)
    {
        $requests=$request->all();
        $faq = Faq::find($id);
        $faq->fill($requests)->save();
        toast(__('Edited successfully'),'success');
        return redirect(route('dashboard.faqs.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy($id)
    {
        $faq= Faq::findOrFail($id);
        $faq->delete();
        toast(__('Deleted successfully'),'success');
        return redirect(route('dashboard.faqs.index'));
    }
}

