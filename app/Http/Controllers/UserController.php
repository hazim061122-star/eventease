<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                  ->orWhere('username', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->orderByRaw('is_active ASC')->orderBy('full_name')->paginate(20);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username'   => 'required|string|max:50|unique:users,username',
            'full_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:100|unique:users,email',
            'password'   => 'required|string|min:8',
            'role'       => 'required|in:GM,Sales,Operations,Accounts,Admin,Customer',
            'department' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'username'   => $validated['username'],
            'full_name'  => $validated['full_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => $validated['role'],
            'department' => $validated['department'] ?? null,
            'is_active'  => $request->boolean('is_active', true),
        ]);

        if ($user->isCustomer()) {
            $client = Client::where('email_hash', Client::lookupHash($user->email))->first() ?? new Client();
            $client->fill([
                'user_id' => $user->id,
                'client_name' => $client->client_name ?: $user->full_name,
                'contact_person' => $client->contact_person ?: $user->full_name,
                'email' => $user->email,
            ])->save();
        }

        AuditLog::record('CREATE', 'users', $user->id, null, $user->only(['username', 'full_name', 'role']));

        return redirect()->route('users.index')->with('success', "User '{$user->full_name}' created successfully.");
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name'  => 'required|string|max:100',
            'email'      => 'required|email|max:100|unique:users,email,' . $user->id,
            'role'       => 'required|in:GM,Sales,Operations,Accounts,Admin,Customer',
            'department' => 'nullable|string|max:50',
            'password'   => 'nullable|string|min:8',
        ]);

        $old = $user->only(['full_name', 'email', 'role', 'department', 'is_active']);

        $user->full_name  = $validated['full_name'];
        $user->email      = $validated['email'];
        $user->role       = $validated['role'];
        $user->department = $validated['department'] ?? null;
        $user->is_active  = $request->boolean('is_active');

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        if ($user->isCustomer()) {
            $client = $user->client ?? Client::where('email_hash', Client::lookupHash($user->email))->first() ?? new Client();
            $client->fill([
                'user_id' => $user->id,
                'client_name' => $client->client_name ?: $user->full_name,
                'contact_person' => $client->contact_person ?: $user->full_name,
                'email' => $user->email,
            ])->save();
        }

        // If user was just activated (was inactive before), send them a welcome notification
        if (!$old['is_active'] && $user->is_active) {
            Notification::create([
                'user_id' => $user->id,
                'type'    => 'Account Activated',
                'message' => 'Your account has been activated. Welcome to EventEase!',
            ]);
        }

        AuditLog::record('UPDATE', 'users', $user->id, $old, $user->only(['full_name', 'role', 'department', 'is_active']));

        return redirect()->route('users.index')->with('success', "User '{$user->full_name}' updated successfully.");
    }

    // Quick toggle active/inactive from the user list
    public function toggleStatus(User $user)
    {
        // Prevent admin from disabling their own account
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot disable your own account.');
        }

        $wasInactive = !$user->is_active;
        $user->is_active = !$user->is_active;
        $user->save();

        AuditLog::record('UPDATE', 'users', $user->id, null, ['is_active' => $user->is_active]);

        // Welcome notification when activating
        if ($wasInactive && $user->is_active) {
            Notification::create([
                'user_id' => $user->id,
                'type'    => 'Account Activated',
                'message' => 'Your account has been activated by an Administrator. You can now log in to EventEase.',
            ]);
        }

        $action = $user->is_active ? 'activated' : 'disabled';
        return back()->with('success', "Account for '{$user->full_name}' has been {$action}.");
    }
}
