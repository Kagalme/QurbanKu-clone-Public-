<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display the user management page.
     * Only accessible by admin.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $users = User::orderByRaw("FIELD(role, 'admin', 'panitia', 'petugas')")->orderBy('name')->get();

        return view('users', compact('user', 'users'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,panitia,petugas',
            'rw' => 'nullable|required_if:role,petugas|string|max:10',
        ], [
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
            'rw.required_if' => 'RW wajib diisi untuk role Petugas.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'rw' => $request->role === 'petugas' ? $request->rw : null,
        ]);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();

        if ($currentUser->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,panitia,petugas',
            'rw' => 'nullable|required_if:role,petugas|string|max:10',
        ], [
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
            'rw.required_if' => 'RW wajib diisi untuk role Petugas.',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'rw' => $request->role === 'petugas' ? $request->rw : null,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        $currentUser = Auth::user();

        if ($currentUser->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Cannot delete yourself
        if ($currentUser->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus!');
    }
}
