<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:staff,admin']);
    }

    public function dashboard()
    {
        return app(DashboardController::class)->staffDashboard();
    }

    public function reports()
    {
        $user = Auth::user();

        $reports = [
            'today_sales' => 0,
            'this_week_sales' => 0,
            'personal_transactions' => [],
        ];

        return view('staff.reports', compact('reports', 'user'));
    }
}
