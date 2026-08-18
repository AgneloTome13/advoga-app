<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_lawyers' => User::where('role', 'lawyer')->count(),
            'total_clients' => User::where('role', 'client')->count(),
            'total_cases' => LegalCase::count(),
            'active_cases' => LegalCase::whereNotIn('status', ['closed', 'archived'])->count(),
            'closed_cases' => LegalCase::whereIn('status', ['closed', 'archived'])->count(),
        ];

        $recentCases = LegalCase::with(['client.user', 'lawyer.user'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCases'));
    }
}
