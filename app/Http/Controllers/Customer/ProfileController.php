<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'password' => 'sometimes|string|min:6',
            'phone' => 'sometimes|string|max:20',
            'address' => 'sometimes|string|max:500'
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
        }

        if ($request->has('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Update customer
        if ($request->has('phone') || $request->has('address')) {
            $user->customer->update([
                'phone' => $request->phone ?? $user->customer->phone,
                'address' => $request->address ?? $user->customer->address
            ]);
        }

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->load('customer')
        ]);
    }

    /**
     * Update address
     */
    public function updateAddress(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:500'
        ]);

        $user = Auth::user();
        $user->customer->update(['address' => $request->address]);

        Cart::where('user_id', $user->id)->update(['address' => $request->address]);

        return response()->json(['message' => 'Address updated successfully']);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}
