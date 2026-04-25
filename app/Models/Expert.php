<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expert extends Model
{
    protected $fillable = ['user_id', 'num_agrement'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rapports()
    {
        return $this->hasMany(RapportExpertise::class, 'expert_id');
    }

    public function sinistres()
    {
        return $this->hasMany(Sinistre::class, 'expert_id');
    }
}

