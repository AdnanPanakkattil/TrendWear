<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class BackendController extends Controller
{
    public function index(): View
    {
        return view('backend.dashboard');
    }

    public function profile(): View
    {
        $user = Auth::user();

        return view('backend.profile', [
            'user' => $user,
            'displayName' => $user?->name ?? ($user?->username ?? 'John Doe'),
            'displayEmail' => $user?->email ?? 'john@example.com',
            'displayPhone' => $user?->mobile_no ?? '+91 98765 43210',
        ]);
    }
}
