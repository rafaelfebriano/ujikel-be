<?php

namespace App\Http\Controllers;

use App\Models\StatusHistory;

class StatusHistoryController extends Controller
{
    public function index()
    {
        $histories = StatusHistory::with('user')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $histories
        ]);
    }
}
