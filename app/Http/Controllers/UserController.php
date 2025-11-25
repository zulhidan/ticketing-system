<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class UserController extends Controller
{
    public function dashboard()
    {
        $tickets = Ticket::where('user_id', auth()->id())->latest()->get();
        return view('user.userdashboard', compact('tickets'));
    }
}