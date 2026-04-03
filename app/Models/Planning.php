<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasFactory;

    protected $fillable = [
        'medecin_id',
        'semaine',
        'annee',
        'creneaux',
    ];

    protected $casts = [
        'creneaux' => 'array', // ← important pour JSON
    ];

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}