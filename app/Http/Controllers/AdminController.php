<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $tickets = Ticket::with('user')->latest()->get();
        return view('admin.dashboard', compact('tickets'));
    }
}