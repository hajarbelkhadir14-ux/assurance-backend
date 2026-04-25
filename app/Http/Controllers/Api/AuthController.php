<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. VALIDATION (CLIENT ONLY)
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'num_police'  => 'required|unique:clients,num_police',
            'telephone'   => 'nullable|string|max:20',
            'password'    => 'required|string|min:8|confirmed',
        ]);

        try {
            // 2. CREATE USER (FORCE ROLE = CLIENT)
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'telephone' => $request->telephone,
                'password'  => Hash::make($request->password),
                'role'      => 'client', // ✅ IMPORTANT
            ]);

            // 3. CREATE CLIENT RECORD
            Client::create([
                'user_id'    => $user->id,
                'num_police' => $request->num_police,
            ]);

            return response()->json([
                'message' => 'Compte client créé avec succès',
                'user'    => $user
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur serveur: ' . $e->getMessage()
            ], 500);
        }
    }
}