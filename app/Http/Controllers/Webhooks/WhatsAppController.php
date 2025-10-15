<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function handle(Request $request)
    {
        // TODO: Verify WhatsApp webhook token (if required)
        Log::info('WhatsApp webhook received', ['payload' => $request->all()]);

        // TODO: Process message / delivery status / template callback
        return response()->json(['status' => 'ok']);
    }
}
