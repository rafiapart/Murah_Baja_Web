<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class KelolaAdminController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::orderByRaw("CASE WHEN role = 'kepala_toko' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        $editUser = null;
        if ($request->filled('edit')) {
            $editUser = User::find($request->integer('edit'));
        }

        return view('admin.index', compact('users', 'editUser'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9._]+@gmail\.com$/i', 'unique:users,username'],
            'password' => ['required', 'string', 'min:5'],
            'role' => ['required', 'in:admin,kepala_toko'],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'username.regex' => 'Username harus berupa alamat Gmail yang berakhiran @gmail.com.',
            'password.min' => 'Password minimal 5 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.index')->with('success', 'Data akun pengguna berhasil disimpan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9._]+@gmail\.com$/i', 'unique:users,username,'.$user->id],
            'password' => ['nullable', 'string', 'min:5'],
            'role' => ['required', 'in:admin,kepala_toko'],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'username.regex' => 'Username harus berupa alamat Gmail yang berakhiran @gmail.com.',
            'password.min' => 'Password minimal 5 karakter.',
        ]);

        $payload = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.index')->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.index')->with('error', 'Anda tidak dapat menghapus akun yang sedang aktif.');
        }

        if ($user->isKepalaToko() && User::where('role', 'kepala_toko')->count() <= 1) {
            return redirect()->route('admin.index')->with('error', 'Minimal harus ada satu akun Kepala Toko.');
        }

        $user->delete();

        return redirect()->route('admin.index')->with('success', 'Data akun pengguna berhasil dihapus.');
    }
}
