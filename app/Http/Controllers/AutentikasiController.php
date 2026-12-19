<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AutentikasiController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'regex:/^[A-Za-z0-9._]+@gmail\.com$/i'],
            'password' => ['required', 'string', 'min:5'],
        ], [
            'username.required' => 'Alamat Gmail wajib diisi.',
            'username.regex' => 'Username harus berupa alamat Gmail yang berakhiran @gmail.com.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 5 karakter.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['login' => 'Alamat Gmail atau password yang Anda masukkan salah.']);
        }

        $request->session()->regenerate();

        return $this->redirectByRole(Auth::user());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole($user): RedirectResponse
    {
        if ($user->isKepalaToko()) {
            return redirect()->route('monitoring.index');
        }

        return redirect()->route('spk.index');
    }
}
