<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminController extends Controller
{
    // READ: Paparkan senarai staff
    public function index(Request $request)
    {
        $query = User::query();

        // Jika ada request filter status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('user_id')->get();
        
        return view('admin_dashboard', compact('users'));
    }

    // CREATE + UPDATE
    public function store(Request $request)
    {
        // CHECK IF UPDATE
        if ($request->filled('user_id')) {

            // validation for update (password optional)
            $request->validate([
                'full_name' => 'required',
                'username'  => 'required',
                'user_role' => 'required',
                'username'  => 'required'
            ]);

            $updateData = [
                'full_name' => $request->full_name,
                'username'  => $request->username,
                'user_role' => $request->user_role,
            ];

            // update password only if filled
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            User::where('user_id', $request->user_id)
                ->update($updateData);

            return back()->with('success', 'Staf berjaya dikemaskini!');
        }

        // INSERT (CREATE NEW STAFF)
        $request->validate([
            'full_name' => 'required',
            'username'  => 'required|unique:users,username',
            'user_role' => 'required',
            'password'  => 'required'
        ]);

        $prefix = match ($request->user_role) {
            'Administrator' => 'A',
            'Staff' => 'F',
            'manager' => 'C',
            default => 'U'
        };

        $lastUser = User::where('user_id', 'like', $prefix . '%')
                ->orderBy('user_id', 'desc')
                ->first();

        if ($lastUser && $lastUser->user_id) {
            $number = (int) substr($lastUser->user_id, 1);
            $number++;
        } else {
            $number = 1;
        }

        $userId = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);

        User::create([
            'user_id' => $userId,  
            'full_name' => $request->full_name,
            'username'  => $request->username,
            'password'  => Hash::make($request->password),
            'user_role' => $request->user_role,
            'status'    => 'approved'
        ]);

        return back()->with('success', 'Staf berjaya ditambah!');
    }

    // DELETE
    public function destroy($user_id)
    {
        User::where('user_id', $user_id)->delete();

        return back()->with('delete_success', 'Account has been deleted successfully.');
    }
    // Tambah fungsi ini di dalam AdminController
    public function approve($user_id) 
    {
        User::where('user_id', $user_id)->update(['status' => 'approved']);

        return back()->with('success', 'Akaun staf telah diluluskan!');
    }
}