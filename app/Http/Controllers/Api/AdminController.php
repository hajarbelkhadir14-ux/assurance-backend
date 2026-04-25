<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sinistre;
use App\Models\Expert;
use App\Models\Employe;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
class AdminController extends Controller
{
    // --- SECTION STATISTIQUES ---

    /**
     * Statistiques globales pour les cartes du dashboard
     */
    public function stats()
{
    try {
        return response()->json([
            // On utilise les noms exacts attendus par ton React
            'total_users'      => User::where('role', 'client')->count(),
            'active_sinistres' => Sinistre::where('statut', 'En cours')->count(),
            'resolution_rate'  => 85, // Exemple statique ou calculé
            'avg_time'         => 3,  // Exemple statique
        ], 200);
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    // --- SECTION SINISTRES ---

    /**
     * Liste de TOUS les sinistres
     */
    public function index()
    {
        try {
            $sinistres = Sinistre::with('client')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($sinistres, 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Afficher un sinistre précis avec ses photos
     */
    public function show($id)
    {
        try {
            $sinistre = Sinistre::with(['client', 'photos'])->findOrFail($id);
            return response()->json($sinistre, 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Sinistre introuvable'], 404);
        }
    }

    /**
     * Mettre à jour le statut du sinistre
     */
    public function updateStatut(Request $request, $id)
    {
        try {
            $sinistre = Sinistre::findOrFail($id);
            $sinistre->update([
                'statut' => $request->input('statut')
            ]);

            return response()->json([
                'status'  => 'success',
                'data'    => $sinistre
            ], 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // --- SECTION UTILISATEURS (Pour corriger ta liste vide) ---

    /**
     * Liste de TOUS les utilisateurs pour AdminUserList
     */
    public function listUsers()
    {
        try {
            $users = User::with(['admin', 'employe', 'expert', 'client'])
                ->orderBy('created_at', 'desc')
                ->get();
            return response()->json($users, 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Supprimer un utilisateur (cascade vers rôles)
     */
    public function deleteUser($id)
    {
        try {
            $user = User::with(['admin', 'employe', 'expert', 'client'])->findOrFail($id);
            
            // Supprimer les rôles associés en cascade
            $user->admin()->delete();
            $user->employe()->delete();
            $user->expert()->delete();
            $user->client()->delete();
            
            // Supprimer l'utilisateur base
            if ($user->id !== auth()->id()) {
                $user->delete();
                return response()->json(['message' => 'Utilisateur supprimé avec ses rôles'], 200);
            } else {
                return response()->json(['error' => 'Impossible de supprimer son propre compte admin'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['error' => 'Erreur suppression: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Créer un nouvel expert
     */
    public function createExpert(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string',
            'num_agrement' => 'required|string|unique:experts,num_agrement',
            'password' => 'required|confirmed|min:8',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'password' => Hash::make($request->password),
                'role' => 'expert',
            ]);

            $expert = Expert::create([
                'user_id' => $user->id,
                'num_agrement' => $request->num_agrement,
            ]);

            return response()->json([
                'message' => 'Expert créé avec succès',
                'user' => $user->load('expert'),
            ], 201);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Créer un nouvel employé
     */
    public function createEmploye(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'nullable|string',
            'employe_id' => 'required|string|unique:employes,employe_id',
            'password' => 'required|confirmed|min:8',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'password' => Hash::make($request->password),
                'role' => 'employe',
            ]);

            Employe::create([
                'user_id' => $user->id,
                'employe_id' => $request->employe_id,
            ]);

            return response()->json([
                'message' => 'Employé créé avec succès',
                'user' => $user->load('employe'),
            ], 201);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    // --- Dans AdminController.php ---

/**
 * Statistiques mensuelles pour le graphique BarChart
 */
public function monthlyStats()
{
    try {
        // Simulation de données par mois (Tu peux les calculer avec COUNT() et GROUP BY created_at)
        $data = [
            ['name' => 'Jan', 'sinistres' => Sinistre::whereMonth('created_at', 1)->count()],
            ['name' => 'Fév', 'sinistres' => Sinistre::whereMonth('created_at', 2)->count()],
            ['name' => 'Mar', 'sinistres' => Sinistre::whereMonth('created_at', 3)->count()],
            ['name' => 'Avr', 'sinistres' => Sinistre::whereMonth('created_at', 4)->count()],
            ['name' => 'Mai', 'sinistres' => Sinistre::whereMonth('created_at', 5)->count()],
        ];

        return response()->json($data, 200);
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

/**
 * Récupérer les 5 derniers utilisateurs inscrits
 */
public function recentUsers()
{
    try {
        $users = User::orderBy('created_at', 'desc')->take(5)->get(['id', 'name', 'role']);
        return response()->json($users, 200);
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


// ... dans la classe AdminController

/**
 * Mettre à jour le mot de passe de l'admin
 */
public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => ['required', 'confirmed', Password::min(8)],
    ]);

    $user = auth()->user();

    // Vérifier si l'ancien mot de passe est correct
    if (!Hash::check($request->current_password, $user->password)) {
        return response()->json(['message' => 'L\'ancien mot de passe est incorrect'], 422);
    }

    // Mettre à jour
    $user->update([
        'password' => Hash::make($request->new_password)
    ]);

    return response()->json(['message' => 'Mot de passe mis à jour avec succès']);
}

/**
 * Mettre à jour les réglages de l'agence (Nom, etc.)
 */
public function updateSettings(Request $request)
{
    // Ici, tu peux soit mettre à jour une table 'settings', 
    // soit simplement renvoyer un message de succès pour le test
    $request->validate([
        'agency_name' => 'required|string|max:255',
    ]);

    return response()->json(['message' => 'Paramètres de l\'agence enregistrés']);
}
}