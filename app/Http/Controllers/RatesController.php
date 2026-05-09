<?php

namespace App\Http\Controllers;

use App\Models\CommisionRate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class RatesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $rate = CommisionRate::all();

        return response()->json([
            'success' => true,
            'data' => $rate,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'level' => ['required', 'string', 'max:255'],
            'rate' => ['required', 'numeric', 'min:0'],
        ]);

        $rate = CommisionRate::create([
            'level' => $request->level,
            'rate' => $request->rate,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rate created successfully.',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $rate = CommisionRate::find($id);

        if (!$rate) {
            return response()->json([
                'success' => false,
                'message' => 'Rate not found.',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $rate,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CommisionRate $rate): JsonResponse
    {
        $request->validate([
            'level' => 'required|integer',
            'rate' => 'required|numeric',
        ]);

        $rate->update([
            'level' => $request->level,
            'rate' => $request->rate,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rate updated successfully.',
            'data' => $rate,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CommisionRate $rate): JsonResponse
    {
        $rate->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rate deleted successfully.',
        ]);
    }
}
