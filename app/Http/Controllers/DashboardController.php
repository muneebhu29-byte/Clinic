<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => view('Admin.home'),
            default => view('Admin.role-home', ['user' => $user]),
        };
    }
}