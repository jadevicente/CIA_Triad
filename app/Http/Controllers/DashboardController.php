<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $user = Auth::user();

        $stats = [
            'total_staff' => User::where('role', 'staff')->where('is_active', true)->count(),
            'active_sessions' => $this->getActiveSessionsCount(),
            'total_users' => User::where('is_active', true)->count(),
            'system_status' => 'operational',
        ];

        $recent_activities = [
            ['action' => 'User Login', 'user' => 'staff', 'time' => now()->subMinutes(15), 'ip' => '192.168.1.100'],
            ['action' => 'System Access', 'user' => 'admin', 'time' => now()->subHour(), 'ip' => '192.168.1.101']
        ];

        return view('dashboard.admin', compact('stats', 'recent_activities', 'user'));
    }

    public function staffDashboard()
    {
        $user = Auth::user();

        $stats = [
            'today_transactions' => 0,
            'shift_start' => $user->last_login_at ? $user->last_login_at->format('H:i:s') : 'N/A',
            'quick_actions' => [
                'Process Sale' => route('sales.create'),
                'Check Inventory' => route('inventory.index'),
                'View Reports' => route('staff.reports'),
            ],
        ];

        $recent_transactions = [
            ['id' => 'TXN001', 'amount' => '₱125.50', 'items' => 3, 'time' => now()->subMinutes(30)],
            ['id' => 'TXN002', 'amount' => '₱89.25', 'items' => 2, 'time' => now()->subHour()],
        ];

        return view('dashboard.staff', compact('stats', 'recent_transactions', 'user'));
    }

    private function getActiveSessionsCount()
    {
        return User::where('last_login_at', '>', now()->subHours(8))->count();
    }
}
