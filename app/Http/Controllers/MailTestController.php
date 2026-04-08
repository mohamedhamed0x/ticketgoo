<?php

namespace App\Http\Controllers;

use App\Services\GraphMailService;

class MailTestController extends Controller
{
    public function test()
    {
        app(GraphMailService::class)->sendMail(
            config('services.graph.user'),
            'Test Email',
            '<p>This is a test email from Microsoft Graph.</p>'
        );

        return 'Email sent';
    }
}
