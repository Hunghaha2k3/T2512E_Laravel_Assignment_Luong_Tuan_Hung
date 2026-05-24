<?php

namespace App\Http\Controllers;

use App\Models\FcmToken;
use Illuminate\Http\Request;

class FcmTokenController extends Controller
{
    /**
     * Store FCM token
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        // Update or create the token record
        FcmToken::updateOrCreate(
            ['token' => $validated['token']],
            [
                'user_agent' => $request->header('User-Agent'),
            ]
        );

        return response()->json(['message' => 'FCM token saved successfully.'], 200);
    }
}
