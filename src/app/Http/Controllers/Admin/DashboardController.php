<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Sanctum\PersonalAccessToken;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        // Get statistics for dashboard
        $totalUsers = User::count();
        $totalCustomers = User::where('type', 'user')->count();
        $totalAdmins = User::where('type', 'admin')->count();
        $totalTokens = PersonalAccessToken::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCustomers', 
            'totalAdmins',
            'totalTokens'
        ));
    }
}
