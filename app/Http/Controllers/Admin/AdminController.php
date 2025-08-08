<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CallerId;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'active_users' => User::where('role', 'user')->where('is_active', true)->count(),
            'total_caller_ids' => CallerId::count(),
            'active_caller_ids' => CallerId::where('is_active', true)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Show users management
     */
    public function users()
    {
        $users = User::where('role', 'user')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show create user form
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Store new user
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'is_active' => true,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    /**
     * Show edit user form
     */
    public function editUser(User $user)
    {
        if ($user->isAdmin()) {
            abort(403, 'Cannot edit admin users.');
        }

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            abort(403, 'Cannot edit admin users.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'is_active' => 'boolean',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) {
            abort(403, 'Cannot delete admin users.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    /**
     * Show caller IDs management
     */
    public function callerIds()
    {
        $callerIds = CallerId::with('users')->paginate(20);
        return view('admin.caller-ids.index', compact('callerIds'));
    }

    /**
     * Show create caller ID form
     */
    public function createCallerId()
    {
        return view('admin.caller-ids.create');
    }

    /**
     * Store new caller ID
     */
    public function storeCallerId(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|unique:caller_ids',
            'description' => 'nullable|string|max:255',
        ]);

        CallerId::create([
            'phone_number' => $request->phone_number,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('admin.caller-ids')->with('success', 'Caller ID created successfully.');
    }

    /**
     * Show edit caller ID form
     */
    public function editCallerId(CallerId $callerId)
    {
        return view('admin.caller-ids.edit', compact('callerId'));
    }

    /**
     * Update caller ID
     */
    public function updateCallerId(Request $request, CallerId $callerId)
    {
        $request->validate([
            'phone_number' => 'required|string|unique:caller_ids,phone_number,' . $callerId->id,
            'description' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $callerId->update([
            'phone_number' => $request->phone_number,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.caller-ids')->with('success', 'Caller ID updated successfully.');
    }

    /**
     * Delete caller ID
     */
    public function deleteCallerId(CallerId $callerId)
    {
        $callerId->delete();

        return redirect()->route('admin.caller-ids')->with('success', 'Caller ID deleted successfully.');
    }

    /**
     * Show assign caller IDs form
     */
    public function assignCallerIds(User $user)
    {
        if ($user->isAdmin()) {
            abort(403, 'Cannot assign caller IDs to admin users.');
        }

        $callerIds = CallerId::active()->get();
        $assignedCallerIds = $user->callerIds->pluck('id')->toArray();

        return view('admin.users.assign-caller-ids', compact('user', 'callerIds', 'assignedCallerIds'));
    }

    /**
     * Update caller ID assignments
     */
    public function updateCallerIdAssignments(Request $request, User $user)
    {
        if ($user->isAdmin()) {
            abort(403, 'Cannot assign caller IDs to admin users.');
        }

        $request->validate([
            'caller_ids' => 'array',
            'caller_ids.*' => 'exists:caller_ids,id',
        ]);

        $callerIds = $request->input('caller_ids', []);
        $user->callerIds()->sync($callerIds);

        return redirect()->route('admin.users')->with('success', 'Caller ID assignments updated successfully.');
    }
}