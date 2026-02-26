<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserApiController extends Controller
{
    /**
     * Display a listing of the resource with pagination.
     */
    public function index(Request $request)
    {
        try {
            $perPage = (int) $request->get('per_page', 10);
            $page = (int) $request->get('page', 1);
            $perPage = min(max($perPage, 1), 50);

            $users = User::orderBy('employee_id', 'asc')
                ->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'data' => collect($users->items())->map(function ($user) {
                    return $this->formatUser($user);
                })->values()->all(),
                'pagination' => [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                    'has_more' => $users->hasMorePages(),
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $user = User::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $this->formatUser($user),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 404);
        }
    }

    /**
     * Format user for API response.
     */
    private function formatUser(User $user): array
    {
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
    }
}
