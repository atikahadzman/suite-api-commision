<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Roles;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $users = User::with('role:id,name')->get();

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['required', 'string', 'max:20'],
            'username_tiktok' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:1,2'], // 1 = Active, 2 = Inactive
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'username_tiktok' => $request->username_tiktok,
            'status' => $request->status,
            'role_id' => $request->role_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully.',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $fields = [
            'name', 
            'email', 
            'password',
            'phone', 
            'username_tiktok', 
            'status', 
            'role_id', 
            'level'
        ];

        $data = array_filter(
            $request->only($fields),
            fn($value) => !is_null($value)
        );

        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
     
        $user->update($data);

        return response()->json([
            'message' => 'User updated successfully.',
            'data' => $user->fresh(),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
        ]);
    }

    public function managerList(): JsonResponse
    {
        $managers = User::whereHas('role', function ($query) {
                $query->where('name', 'like', '%manager%');
            })
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $managers,
        ]);
    }
}
