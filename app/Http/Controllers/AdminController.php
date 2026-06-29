<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('username', 'like', "%$q%")
                   ->orWhere('full_name', 'like', "%$q%")
                   ->orWhere('email', 'like', "%$q%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $admins = $query->orderBy('role')->orderBy('full_name')->paginate(15)->withQueryString();

        return view('admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username'              => 'required|string|max:50|unique:users',
            'full_name'             => 'required|string|max:100',
            'email'                 => 'nullable|email|max:100',
            'role'                  => 'required|in:super_admin,admin',
            'password'              => 'required|string|min:6|confirmed',
            'is_active'             => 'boolean',
        ], [
            'username.unique'   => 'Username sudah digunakan.',
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        $validated['password']  = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $user = User::create($validated);
        ActivityLog::record('USER_CREATED', "Administrator '{$user->username}' ({$user->role}) ditambahkan");

        return redirect()->route('admins.index')
            ->with('success', "Administrator '{$user->username}' berhasil ditambahkan.");
    }

    public function edit(User $admin)
    {
        return view('admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin)
    {
        $validated = $request->validate([
            'full_name'  => 'required|string|max:100',
            'email'      => 'nullable|email|max:100',
            'role'       => 'required|in:super_admin,admin',
            'password'   => 'nullable|string|min:6|confirmed',
            'is_active'  => 'boolean',
        ], [
            'password.min'      => 'Password minimal 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Prevent deactivating your own account
        if ($admin->id === auth()->id()) {
            $validated['is_active'] = true;
        } else {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $admin->update($validated);
        ActivityLog::record('USER_UPDATED', "Administrator '{$admin->username}' diperbarui");

        return redirect()->route('admins.index')
            ->with('success', "Administrator '{$admin->username}' berhasil diperbarui.");
    }

    public function destroy(User $admin)
    {
        if ($admin->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $username = $admin->username;
        $admin->delete();
        ActivityLog::record('USER_DELETED', "Administrator '$username' dihapus");

        return redirect()->route('admins.index')
            ->with('success', "Administrator '$username' berhasil dihapus.");
    }

    public function toggleActive(User $admin)
    {
        if ($admin->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat membekukan akun sendiri.');
        }

        $admin->update(['is_active' => ! $admin->is_active]);
        $state = $admin->is_active ? 'diaktifkan' : 'dibekukan';
        ActivityLog::record('USER_TOGGLED', "Administrator '{$admin->username}' $state");

        return back()->with('success', "Administrator '{$admin->username}' berhasil $state.");
    }
}
