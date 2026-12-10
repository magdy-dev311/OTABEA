<?php

namespace App\Http\Controllers;

use App\Models\Center;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class CenterRegistrationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'center_name' => 'required|string|min:3|max:255',
            'manager_name' => 'required|string|min:3|max:255',
            'phone' => 'required|regex:/^01[0125][0-9]{8}$/',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['manager_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'center_owner',
            ]);
            $center = Center::create([
                'name' => $validated['center_name'],
                'owner_id' => $user->id,
            ]);
            $subscription = Subscription::create([
                'center_id' => $center->id,
                'plan' => 'trial',
                'status' => 'trialing',
                'trial_starts_at' => now(),
                'trial_ends_at' => now()->addDays(30),
            ]);
            return $user;
        });
        Auth::login($user);
        return response()->json([
            'message' => 'Center registered successfully!',
            'user' => $user,
        ]);
    }
}
