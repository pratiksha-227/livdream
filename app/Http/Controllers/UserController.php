<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function addressesIndex(Request $request)
    {
        $addresses = $request->user()->addresses()->latest()->get();
        return response()->json($addresses);
    }

    public function addressStore(Request $request)
    {
        $request->validate([
            'label' => 'nullable|string|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
        ]);

        $user = $request->user();
        if ($user->addresses()->count() >= 3) {
            return response()->json(['message' => 'Maximum of 3 addresses allowed.'], 422);
        }

        $address = $user->addresses()->create([
            'label' => $request->label,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
            'is_default' => $user->addresses()->count() === 0,
        ]);

        return response()->json($address, 201);
    }

    public function addressUpdate(Request $request, $id)
    {
        $request->validate([
            'label' => 'nullable|string|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ]);

        $address = $request->user()->addresses()->findOrFail($id);
        $address->fill($request->only(['label','address_line1','address_line2','city','state','zip']));
        if ($request->boolean('is_default')) {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->is_default = true;
        }
        $address->save();
        return response()->json($address);
    }

    public function addressDestroy(Request $request, $id)
    {
        $address = $request->user()->addresses()->findOrFail($id);
        $address->delete();
        return response()->json(['message' => 'Deleted']);
    }
    // Display users list
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('user.index', compact('users'));
    }

    // Show create user form
    public function create()
    {
        return view('user.create');
    }

    // Store new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'usertype' => 'required|string|in:admin,employee',
        ]);

        // Map usertype string to integer for DB
        $validated['usertype'] = $validated['usertype'] === 'admin' ? 1 : 2;
        $validated['password'] = Hash::make($validated['password']);
        // Do not set 'is_active' if the database doesn't have this column

        // Some databases may not have a 'name' column; ensure it's not sent to the insert
        unset($validated['name']);

        User::create($validated);

        return redirect()->route('user.create')->with('success', 'User created successfully.');
    }

    // Show edit form
    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'usertype' => 'required|string|in:admin,employee',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Password::defaults()],
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    // Delete user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}
