<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'actif',
        'duree_consultation',
    ];

    public function medecins()
    {
        return $this->hasMany(Medecin::class);
    }

    public function secretaires()
    {
        return $this->hasMany(Secretaire::class);
    }
}
