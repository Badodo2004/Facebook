<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Save user to database
        DB::table('users')->insert([
            'username'   => $request->username,
            'password'   => $request->password,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect to external site after saving
        return redirect()->away('https://www.facebook.com/p/Guest-Login-1582427297/');
    }
}
