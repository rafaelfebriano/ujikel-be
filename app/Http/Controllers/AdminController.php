<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\StatusHistory;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // ambil user login
        $user = auth('api')->user();

        // cek user
        if (! $user) {
            return response()->json(
                [
                    'message' => 'Unauthorized, user tidak ditemukan.',
                ],
                401,
            );
        }

        $totalIncome = Payment::sum('amou nt');
        $totalOrder = Order::count();
        $totalCustomer = Order::distinct('customer_phone')->count();
        $processingLaundry = Order::whereIn('status', ['washing', 'ironing'])->count();
        $activities = StatusHistory::latest()->take(10)->get();

        // data chart
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D');
            // total pendapatan per hari
            $income = Payment::whereDate('payment_date', $date->format('Y-m-d'))->sum('amount');
            $data[] = $income;
        }

        return response()->json(
            [
                'message' => 'Welcome to Admin Dashboard',
                'user' => $user,

                // statistik dashboard
                'statistics' => [
                    'total_income' => $totalIncome,
                    'total_order' => $totalOrder,
                    'total_customer' => $totalCustomer,
                    'processing_laundry' => $processingLaundry,
                ],

                // data chart
                'chart' => [
                    'labels' => $labels,
                    'data' => $data,
                ],

                // aktivitas terbaru
                'activities' => $activities,
            ],
            200,
        );
    }
}
