<?php

namespace App\Http\Controllers\api;

use App\Models\FcmToken;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Services\FirebaseNotificationService;

class FcmController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
            'platform' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        FcmToken::create(
            ['token' => $request->token]
        );

        return response()->json([
            'success' => true,
            'message' => 'FCM token registered successfully.',
        ], 201);
    }

    public function send(FirebaseNotificationService $firebase)
    {
        $tokens = FcmToken::pluck('token')->toArray();

        // send notification to single token/user with data
        $firebase->sendToToken(
            $tokens[0],
            'Test Notification Title',
            'Test Notification Body',
            ['link' => '/about']
        );

        // send notification to multi tokens/users with data
        $report = $firebase->sendToMany(
            $tokens,
            'Test Notification Title',
            'Test Notification Body',
            ['link' => '/about']
        );

        return response()->json([
            'success' => true,
            'success_count' => $report->successes()->count(),
            'failure_count' => $report->failures()->count(),
        ]);
    }
}
