<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PushSubscription;

class PushController extends Controller
{
    public function store(Request $req)
    {
        $data = $req->all();
        PushSubscription::updateOrCreate(
            ['endpoint' => $data['endpoint']],
            [
                'public_key' => $data['keys']['p256dh'] ?? null,
                'auth_token' => $data['keys']['auth'] ?? null,
                'content_encoding' => $data['keys'] ? 'aesgcm' : null,
                'user_agent' => $req->header('User-Agent'),
            ]
        );

        return response()->json(['ok' => true]);
    }
}
