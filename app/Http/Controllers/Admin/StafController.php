<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StafController extends Controller
{
    public function index()
    {
        $stafs = User::with('roles')->orderBy('created_at', 'desc')->get();
        return view('admin.staf.index', compact('stafs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,kasir,gudang',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'is_active' => true,
        ]);

        $user->assignRole($request->role);

        return back()->with('success', 'Staf berhasil ditambahkan!');
    }

    public function update(Request $request, User $staf)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $staf->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,kasir,gudang',
        ]);

        $staf->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        if ($request->filled('password')) {
            $staf->update(['password' => bcrypt($request->password)]);
        }

        $staf->syncRoles([$request->role]);

        return back()->with('success', 'Data staf berhasil diperbarui!');
    }

    public function destroy(User $staf)
    {
        if ($staf->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $staf->delete();
        return back()->with('success', 'Staf berhasil dihapus!');
    }

    public function toggleStatus(User $staf)
    {
        if ($staf->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $staf->update(['is_active' => !$staf->is_active]);
        
        $status = $staf->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun staf berhasil {$status}!");
    }
}
