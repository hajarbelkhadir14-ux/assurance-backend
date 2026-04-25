<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RapportExpertise extends Model {
    use HasFactory;

    protected $table = 'rapports_expertise';

   protected $fillable = [
    'sinistre_id', 
    'expert_id', 
    'marque_modele', 
    'vin', 
    'immatriculation', 
    'km_compteur', 
    'energie', 
    'puissance_fiscale', 
    'date_mec', 
    'verdict', 
    'pieces_rechange', 
    'main_doeuvre', 
    'peinture', 
    'total_ht', 
    'estimation_degats',  // <--- AJOUTEZ CECI
    'commentaires', 
    'expert_photos',
    'maquette_path',
    'score_carrosserie',
    'score_moteur',
    'score_interieur',
    'score_essai_routier'
];

// N'oubliez pas le cast pour les photos si vous les stockez en JSON
protected $casts = [
    'expert_photos' => 'array',
];

    public function expert() {
        return $this->belongsTo(Expert::class, 'expert_id');
    }

    public function sinistre() {
        return $this->belongsTo(Sinistre::class, 'sinistre_id');
    }
}