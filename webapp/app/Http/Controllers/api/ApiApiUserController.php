<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Http\Resources\ApiUserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class ApiApiUserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::all();
        $formattedUsers = $users->map(function ($user) {
            return [
                'user' => $user,
                'links' => $user->getLinks(),
            ];
        });
        return response()->json([
            'users' => $formattedUsers,
        ]);
    }

    public function show($id): JsonResponse
    {
        $user = User::findOrFail($id);
        return response()->json([
            'user' => $user,
            'links' => $user->getLinks(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            // Add validation rules for your user creation here
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        // Create the user
        $user = User::create([
            // Add fields to create a new user
        ]);

        return response()->json([
            'user' => $user,
            'message' => 'User created successfully',
            'links' => $user->getLinks(),
        ]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            // Add validation rules for updating user here
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        // Update the user
        $user->update([
            // Add fields to update the user
        ]);

        return response()->json([
            'user' => $user,
            'message' => 'User updated successfully',
            'links' => $user->getLinks(),
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }
}
