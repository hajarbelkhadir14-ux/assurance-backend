<?php

namespace App\Http\Controllers\Api;

use App\Models\Sinistre;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // Assurez-vous que le package est installé

class ClientSinistreController extends Controller
{
    /**
     * Liste et Stats
     */
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total'      => Sinistre::where('user_id', $userId)->count(),
            'en_cours'   => Sinistre::where('user_id', $userId)->where('statut', 'En cours')->count(),
            'en_attente' => Sinistre::where('user_id', $userId)->where('statut', 'En attente')->count(),
            'approuves'  => Sinistre::where('user_id', $userId)->where('statut', 'Approuvé')->count(),
            'clotures'   => Sinistre::where('user_id', $userId)->where('statut', 'Clôturé')->count(),
        ];

        $list = Sinistre::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'stats'   => $stats,
            'recents' => $list
        ]);
    }

    /**
     * Détails d'un sinistre
     */
    public function show($id)
    {
        $sinistre = Sinistre::with('photos')
            ->where('user_id', Auth::id())
            ->find($id); // find() au lieu de findOrFail pour gérer manuellement la 404

        if (!$sinistre) {
            return response()->json(['message' => 'Sinistre introuvable'], 404);
        }

        return response()->json($sinistre);
    }

    /**
     * Téléchargement de photo
     */
   /**
 * Téléchargement de photo sécurisé
 */
public function downloadPhoto(Request $request)
{
    // 1. Récupérer le chemin envoyé par React
    $path = $request->query('path');

    // 2. Vérifier si le chemin est vide
    if (!$path) {
        return response()->json(['error' => 'Le chemin du fichier est manquant.'], 400);
    }

    // 3. Vérifier si le fichier existe sur le disque 'public'
    // Rappel : Le disque 'public' pointe vers storage/app/public/
    if (Storage::disk('public')->exists($path)) {
        return Storage::disk('public')->download($path);
    }

    // 4. Si le fichier n'existe pas, renvoyer une erreur détaillée
    return response()->json([
        'error' => 'Fichier introuvable sur le serveur.',
        'chemin_tente' => $path,
        'repertoire_complet' => storage_path("app/public/" . $path)
    ], 404);
}

    /**
     * Génération du PDF
     */
    public function downloadPdf($id)
    {
        // Sécurité : on cherche le sinistre appartenant UNIQUEMENT à l'utilisateur connecté
        $sinistre = Sinistre::where('user_id', Auth::id())->where('id', $id)->first();

        if (!$sinistre) {
            return response()->json(['error' => 'Accès non autorisé ou sinistre introuvable'], 404);
        }

        // Vérifiez que le dossier 'resources/views/pdf' existe et contient 'sinistre.blade.php'
        $pdf = Pdf::loadView('pdf.sinistre', compact('sinistre'));
        
        return $pdf->download("Sinistre_#{$sinistre->id}.pdf");
    }
}