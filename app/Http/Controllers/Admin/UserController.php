<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * View all users
     */
    public function index()
    {
        $users = User::with(['author', 'customer'])->get();
        return response()->json($users);
    }

    /**
     * Block user
     */
    public function block($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->type === 'admin') {
            return response()->json(['message' => 'Cannot block admin users'], 403);
        }

        $user->update(['status' => 'blocked']);

        // Revoke all tokens
        $user->tokens()->delete();

        return response()->json([
            'message' => 'User blocked successfully',
            'user' => $user
        ]);
    }

    /**
     * Unblock user
     */
    public function unblock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'approved']);

        return response()->json([
            'message' => 'User unblocked successfully',
            'user' => $user
        ]);
    }
}
