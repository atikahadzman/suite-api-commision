<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sales::with(['user:id,name,email', 'manager:id,name,email'])
            ->latest('sales_date')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $sales,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'manager_id' => ['required', 'numeric', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $manager = User::find($request->manager_id);

        if (!$manager) {
            return response()->json([
                'success' => false,
                'message' => 'Manager not found.',
            ], 404);
        }

        $sale = Sales::create([
            'user_id' => Auth::id(),
            'manager_id' => $request->manager_id,
            'amount' => $request->amount,
            'sales_date' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sale record created successfully.',
            'data' => $sale,
        ], 201);

        // return response()->json([
        //     'auth_id' => Auth::id(),
        //     'user'    => Auth::user(),
        // ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $sale = Sales::find($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => 'Sale record not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $sale,
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sales $sale): JsonResponse
    {
        $request->validate([
            'manager_id' => 'required|numeric|max:255',
            'amount' => 'required|numeric',
        ]);

        $manager = User::find($request->manager_id);

        if (!$manager) {
            return response()->json([
                'success' => false,
                'message' => 'Manager not found.',
            ], 404);
        }

        $sale->update([
            'user_id' => Auth::id(),
            'manager_id' => $request->manager_id,
            'amount' => $request->amount,
            'sales_date' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sale record updated successfully.',
            'data' => $sale,
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sales $sale): JsonResponse
    {
        $sale->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sale record deleted successfully.',
        ], 201);
    }
}
