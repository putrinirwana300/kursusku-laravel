<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; // <-- Tambahan import Auth

class UserController extends Controller
{
    // 1. Tampilkan Daftar User
    public function index()
    {
        $users = User::orderBy('role', 'asc')->get();
        return view('admin.users.index', compact('users'));
    }

    // 2. Form Tambah User
    public function create()
    {
        // Sesuaikan dengan lokasi folder Anda
       return view('admin.users.create');
    }

    // 3. Simpan User Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,operator',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // 4. Hapus User
    public function destroy(User $user)
    {
        // Gunakan Facade Auth agar VS Code tidak rewel
        if (Auth::check() && Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}