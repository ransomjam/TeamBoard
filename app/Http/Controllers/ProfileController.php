<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the signed-in employee's profile and account settings.
     *
     * The forms on this page submit to Fortify's built-in routes
     * (user-profile-information.update and user-password.update).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user()->load('department'),
        ]);
    }
}
