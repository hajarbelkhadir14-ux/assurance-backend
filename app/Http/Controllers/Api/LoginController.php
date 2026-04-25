<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validation
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required',
        ]);

        // 2. Find user (multi-auth system corrected)
        $user = User::where('email', $request->login)
            ->orWhereHas('client', function ($q) use ($request) {
                $q->where('num_police', $request->login);
            })
            ->orWhereHas('expert', function ($q) use ($request) {
                $q->where('num_agrement', $request->login);
            })
            ->orWhereHas('employe', function ($q) use ($request) {
                $q->where('employe_id', $request->login);
            })
            ->orWhereHas('admin', function ($q) use ($request) {
                $q->where('admin_id', $request->login);
            })
            ->first();

        // 3. Check user + password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Identifiants incorrects'
            ], 401);
        }

        // 4. Create token
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Get role-specific identifier
        $identifiant = null;

        switch ($user->role) {
            case 'client':
                $identifiant = optional($user->client)->num_police;
                break;

            case 'expert':
                $identifiant = optional($user->expert)->num_agrement;
                break;

            case 'employe':
                $identifiant = optional($user->employe)->employe_id;
                break;

            case 'admin':
                $identifiant = optional($user->admin)->admin_id;
                break;
        }

        // 6. Response (clean for React)
        return response()->json([
    'token' => $token,
    'user' => [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => strtolower($user->role),
    ]
]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }
}