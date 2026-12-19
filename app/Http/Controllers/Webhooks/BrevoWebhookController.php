<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BrevoWebhookController extends Controller
{
    public function index(Request $request): Response
    {
        return match ($request->string('event')->value()) {
            'unsubscribe' => $this->onUnsubscribe($request->string('email')),
            default => response()->noContent()
        };
    }

    public function onUnsubscribe(string $email): Response
    {
        $user = User::query()->where('email', $email)->firstOrFail();

        $user->update(['marketing_consented_at' => null]);

        return response()->noContent();
    }
}
