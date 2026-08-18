<?php

namespace App\Http\Controllers;

use App\Models\CallLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CallLogController extends Controller
{
    /**
     * Track click-to-call events for analytics and source attribution
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone_dialed' => 'required|string',
            'source_page' => 'nullable|string',
        ]);

        $log = CallLog::create([
            'phone_dialed' => $validated['phone_dialed'],
            'source_page' => $validated['source_page'] ?? url()->previous(),
            'user_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'called_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'call_log_id' => $log->id,
        ]);
    }
}
