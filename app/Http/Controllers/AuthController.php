<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRoute());
        }

        $requestedRole = (string) $request->query('role', User::ROLE_MAHASISWA);
        $validRoles = [User::ROLE_MAHASISWA, User::ROLE_PETUGAS, User::ROLE_ADMIN];
        $activeRole = in_array($requestedRole, $validRoles, true) ? $requestedRole : User::ROLE_MAHASISWA;

        return view('auth.login', [
            'activeRole' => $activeRole,
        ]);
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $identifier = trim((string) $request->validated('identifier'));
        $password = (string) $request->validated('password');
        $loginAs = $request->validated('login_as');

        $user = User::query()
            ->where('nim', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return back()
                ->withInput($request->only('identifier', 'login_as', 'remember'))
                ->withErrors([
                    'identifier' => 'NIM/Email atau password yang Anda masukkan salah.',
                ]);
        }

        if ($loginAs && $user->role !== $loginAs) {
            return back()
                ->withInput($request->only('identifier', 'login_as', 'remember'))
                ->withErrors([
                    'identifier' => "Akun ini terdaftar sebagai {$user->roleLabel()}. Silakan masuk melalui tab {$user->roleLabel()}.",
                ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal')->with('status', 'Anda telah berhasil keluar dari sistem.');
    }
}
