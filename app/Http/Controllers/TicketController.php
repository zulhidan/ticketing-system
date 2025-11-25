<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function create()
    {
        return view('tickets.create');
    }
    
    public function store(Request $request)
    {
        // Simple store method for testing
        return redirect()->back()->with('success', 'Ticket created successfully (test mode)');
    }
    
    public function edit(Ticket $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }
    
    public function update(Request $request, Ticket $ticket)
    {
        // Simple update method for testing
        return redirect()->route('admin.dashboard')->with('success', 'Ticket updated successfully (test mode)');
    }
}