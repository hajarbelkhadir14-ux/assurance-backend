<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['sinistre_id', 'path'];

    public function sinistre() {
        return $this->belongsTo(Sinistre::class);
    }
}