<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserManagementController extends Controller
{
    // Menampilkan daftar admin
    public function index()
    {
        // Ambil semua user yang bukan superadmin
        $users = User::where('role', 'admin')->latest()->paginate(10);
        return view('superadmin.users.index', compact('users'));
    }

    // Menampilkan form tambah admin
    public function create()
    {
        return view('superadmin.users.create');
    }

    // Menyimpan admin baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin', // Otomatis set sebagai admin
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'Akun admin berhasil dibuat.');
    }

    // Menghapus akun admin
    public function destroy(User $user)
    {
        // Pencegahan agar tidak bisa menghapus superadmin lain (jika ada)
        if ($user->role == 'superadmin') {
            return redirect()->route('superadmin.users.index')->with('error', 'Tidak dapat menghapus akun Super Admin.');
        }
        $user->delete();
        return redirect()->route('superadmin.users.index')->with('success', 'Akun admin berhasil dihapus.');
    }
}
