<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            return view('admin.profile', compact('user'));
        } else {
            return view('user.profile', compact('user'));
        }
    }
    
    public function update(Request $request)
    {
        // Simple update for testing
        return redirect()->back()->with('success', 'Profile updated successfully (test mode)');
    }
}