<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Cek jika user bukan admin, redirect ke user dashboard
        if (Auth::user()->email !== 'admin@itsm.test') {
            return redirect()->route('user.dashboard');
        }

        // Data dummy untuk admin dashboard
        $data = [
            'totalTickets' => 25,
            'openTickets' => 8,
            'inProgressTickets' => 5,
            'resolvedTickets' => 12,
            'highPriority' => 3,
            'mediumPriority' => 10,
            'lowPriority' => 12,
            'recentTickets' => [], // Pastikan ini array
            'avgTTO' => 5,
            'avgTTR' => 30
        ];

        return view('dashboard', $data);
    }
}