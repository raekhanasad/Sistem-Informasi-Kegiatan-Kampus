<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $role = $request->role;

        if ($role === 'admin') {
            $user = Admin::where('username', $request->username)->first();
        } else {
            $user = Mahasiswa::where('nim', $request->username)->first();
        }

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Username atau password salah');
        }

        session([
            'user' => $user,
            'role' => $role
        ]);

        return $role === 'admin'
            ? redirect('/admin/dashboard')
            : redirect('/mahasiswa/dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
