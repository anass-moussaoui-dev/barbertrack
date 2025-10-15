<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StripeController extends Controller
{
    public function handle(Request $request)
    {
        // TODO: Verify Stripe signature
        // $payload = $request->getContent();

        Log::info('Stripe webhook received', ['payload' => $request->all()]);

        // TODO: Dispatch job to process the event
        return response()->json(['status' => 'ok']);
    }
}
