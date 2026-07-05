<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        // 1. Validation
        $request->validate([
            'full_name' => 'required',
            'username'  => 'required|unique:users,username',
            'user_role' => 'required',
            'password'  => 'required'
        ]);

        // 2. Logik Auto-Generate ID (Diambil dari AdminController)
        $prefix = match ($request->user_role) {
            'Administrator' => 'A',
            'Staff'         => 'F',
            'manager'       => 'C',
            default         => 'U'
        };

        $lastUser = User::where('user_id', 'like', $prefix . '%')
                ->orderBy('user_id', 'desc')
                ->first();

        $number = ($lastUser && $lastUser->user_id) ? (int) substr($lastUser->user_id, 1) + 1 : 1;
        $userId = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);

        // 3. Insert ke database
        // Nota: Kita set status 'pending' supaya admin boleh approve
        User::create([
            'user_id'   => $userId,
            'full_name' => $request->full_name,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'user_role' => $request->user_role,
            'status'    => 'pending' 
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registration successful! Please wait 24 hours for admin approval.'
        ]);
    }
}