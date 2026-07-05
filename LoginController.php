<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class LoginController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if (!$user) {
        return back()->with('error', 'Wrong Username or Password!');
        }

        // 3. TAMBAH LOGIK INI: Semak status 'pending'
        if ($user->status === 'pending') {
            return back()->with('error', 'Account awaiting admin approval');
        }

        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {

        $request->session()->regenerate();

        $user = Auth::user();

        session([
            'user_id' => Auth::user()->user_id,
            'username' => Auth::user()->username,
            'user_role' => Auth::user()->user_role
        ]);

        switch (strtolower($user->user_role)) {
            case 'administrator':
                return redirect('/administrator');

            case 'staff':
                return redirect('/finance-staff');

            case 'manager':
                return redirect('/credit-history');

            default:
                Auth::logout();
                return back()->with('error', 'Invalid Role!');
        }
    }

    return back()->with('error', 'Wrong Username or Password!');
    }
        public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}