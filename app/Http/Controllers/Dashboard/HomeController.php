<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Newsletter;
use App\Models\SellRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
#[Middleware('auth:admin')]

class HomeController extends Controller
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

    public function message($type)
    {
        $messages = Message::ofType($type)->paginate(10);
        return view('dashboard.messages.index', compact('messages','type'));
    }

    public function updateData()
    {
        Artisan::call('events:fetch');
        Artisan::call('tickets:fetch', ['--delay' => 500]);

        return back();
    }


}


