<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('employee_id', 'asc')->paginate(15);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|unique:users,employee_id|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone_number' => 'required|string|unique:users,phone_number|max:255',
            'address' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'rating' => 'nullable|integer|min:1|max:10',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['password'] = Hash::make('password'); // Default password

        // Handle profile image upload
        if ($request->hasFile('profile')) {
            $validated['profile'] = $request->file('profile')->store('profiles', 'public');
        }

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'address' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'rating' => 'nullable|integer|min:1|max:10',
            'gender' => 'nullable|in:male,female,other',
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;

        // Handle profile image upload
        if ($request->hasFile('profile')) {
            // Delete old profile image if exists
            if ($user->profile) {
                Storage::disk('public')->delete($user->profile);
            }
            $validated['profile'] = $request->file('profile')->store('profiles', 'public');
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Search users by name or employee ID.
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }
        
        $users = User::where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('employee_id', 'LIKE', "%{$query}%");
            })
            ->orderBy('employee_id', 'asc')
            ->get();
            
        // Format users with proper profile URLs like the mobile API
        $formattedUsers = $users->map(function ($user) {
            $profileUrl = null;
            if ($user->profile) {
                $profileUrl = asset('storage/' . $user->profile);
            }

            return [
                'id' => $user->id,
                'employee_id' => $user->employee_id ?? 'N/A',
                'name' => $user->name ?? '',
                'email' => $user->email ?? '',
                'phone_number' => $user->phone_number ?? '',
                'profile' => $profileUrl,
                'rating' => (int) ($user->rating ?? 0),
                'joining_date' => $user->joining_date?->format('Y-m-d'),
                'is_active' => (bool) $user->is_active,
                'company_name' => $user->company_name,
                'address' => $user->address,
                'gender' => $user->gender,
            ];
        })->values()->all();
            
        return response()->json([
            'success' => true,
            'data' => $formattedUsers,
            'count' => $users->count()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Delete profile image if exists
        if ($user->profile) {
            Storage::disk('public')->delete($user->profile);
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
