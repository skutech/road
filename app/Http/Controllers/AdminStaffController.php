<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminStaffController extends Controller
{
    public function create()
    {
        if (auth()->user()->role->name !== 'admin') {
            abort(403);
        }
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role->name !== 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Assuming role_id 2 is Staff based on previous dashboard logic
        // Better to query the Role model
        $staffRole = Role::where('name', 'staff')->first();
        $roleId = $staffRole ? $staffRole->id : 2;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $roleId,
        ]);

        return redirect()->route('admin.users')->with('success', 'New staff member registered successfully!');
    }
}
