<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    // Récupérer le profil du client connecté (Utilisé par MonEspaceClient.js)
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    // Mettre à jour les informations du profil
   public function updateProfile(Request $request)
{
    $user = $request->user();

    $request->validate([
        'nom' => 'required|string|max:255', // Ce que React envoie
        'telephone' => 'nullable|string|max:20',
        'email' => 'required|email|unique:users,email,' . $user->id,
    ]);

    // ICI : On dit à Laravel de mettre 'nom' dans la colonne 'name'
    $user->update([
        'name'      => $request->nom, // <--- Correction ici
        'telephone' => $request->telephone,
        'email'     => $request->email,
    ]);

    return response()->json([
        'message' => 'Profil mis à jour avec succès',
        'user' => $user
    ]);
}
    // Changer le mot de passe
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:8',
        ]);

        // Vérifier si l'ancien mot de passe est correct
        if (!Hash::check($request->currentPassword, $user->password)) {
            return response()->json(['message' => 'Le mot de passe actuel est incorrect'], 401);
        }

        // Mettre à jour
        $user->update([
            'password' => Hash::make($request->newPassword)
        ]);

        return response()->json(['message' => 'Mot de passe modifié avec succès']);
    }

    // --- Tes méthodes existantes ---

    public function show($id) {
        $client = User::where('role', 'client')
                      ->with(['sinistres' => function($query) {
                          $query->latest();
                      }])
                      ->findOrFail($id);
                      
        return response()->json($client);
    }

    public function index() {
        $clients = User::where('role', 'client')->get();
        return response()->json($clients);
    }
}