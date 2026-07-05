<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // ─── Login ───────────────────────────────────────────────────────────────

    public function showLogin()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        // Account exists but is inactive (pending activation or disabled)
        if ($user && !$user->is_active) {
            return back()->withErrors(['username' => 'Your account is pending activation. Please contact the Administrator.'])->onlyInput('username');
        }

        if (!Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            return back()->withErrors(['username' => 'The provided credentials do not match our records.'])->onlyInput('username');
        }

        $request->session()->regenerate();
        AuditLog::record('READ', 'auth_log', auth()->id());

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ─── Forgot Password ─────────────────────────────────────────────────────

    public function showForgotPassword()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.forgot-password');
    }

    /**
     * No email server — verify by username + full name, then set new password directly.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'username'  => 'required|string',
            'full_name' => 'required|string',
            'password'  => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || strtolower(trim($user->full_name)) !== strtolower(trim($request->full_name))) {
            return back()->withErrors(['username' => 'No account found matching that username and full name.'])->onlyInput('username', 'full_name');
        }

        if (!$user->is_active) {
            return back()->withErrors(['username' => 'This account is inactive. Contact your Administrator.'])->onlyInput('username', 'full_name');
        }

        $user->update(['password' => Hash::make($request->password)]);
        AuditLog::record('UPDATE', 'users', $user->id, null, ['action' => 'password_reset_via_forgot']);

        return redirect()->route('login')->with('success', 'Password reset successfully. You can now log in with your new password.');
    }

    // ─── Register / Sign Up ───────────────────────────────────────────────────

    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.register');
    }

    /**
     * Self-registration. Account created as is_active = false.
     * Admin gets an in-app notification to review and activate.
     */
    public function register(Request $request)
    {
        $request->validate([
            'username'   => 'required|string|max:50|unique:users,username',
            'full_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:100|unique:users,email',
            'password'   => 'required|string|min:8|confirmed',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username'   => $request->username,
                'full_name'  => $request->full_name,
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
                'role'       => 'Customer',
                'department' => null,
                'is_active'  => true,
            ]);

            $client = Client::whereNull('user_id')->where('email_hash', Client::lookupHash($request->email))->first() ?? new Client();
            $client->fill([
                'user_id' => $user->id,
                'client_name' => $client->client_name ?: $request->full_name,
                'contact_person' => $client->contact_person ?: $request->full_name,
                'email' => $request->email,
            ])->save();

            AuditLog::record('CREATE', 'users', $user->id, null, $user->only(['username', 'full_name', 'role']));
        });

        return redirect()->route('login')->with('success', 'Customer account created. You can log in now.');
    }

    // ─── Change Password (logged-in user) ────────────────────────────────────

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        AuditLog::record('UPDATE', 'users', $user->id, null, ['action' => 'password_changed']);

        return back()->with('success', 'Password changed successfully.');
    }
}
