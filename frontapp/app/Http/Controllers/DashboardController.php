<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard.
     */
    public function index()
    {
        $totalActivities = Activity::count();
        $totalTransactions = Activity::sum('total_transactions');
        $totalRules = Activity::sum('total_rules');
        $completedActivities = Activity::where('status', 'completed')->count();

        $recentActivities = Activity::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalActivities',
            'totalTransactions',
            'totalRules',
            'completedActivities',
            'recentActivities'
        ));
    }
}
