<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $message = strtolower($request->message);
        $reply = "";

        if (str_contains($message, 'sinistre')) {
            $reply = "Vous pouvez déclarer un sinistre ici 👉 /sinistre/create";
        } elseif (str_contains($message, 'accident')) {
            $reply = "En cas d'accident, veuillez déclarer un sinistre immédiatement.";
        } elseif (str_contains($message, 'contrat')) {
            $reply = "Consultez vos contrats dans votre espace client.";
        } elseif (str_contains($message, 'suivi')) {
            $reply = "Vous pouvez suivre votre dossier dans votre dashboard.";
        } else {
            $reply = "Pouvez-vous préciser votre demande ?";
        }

        return response()->json([
            'reply' => $reply
        ]);
    }
}