<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['nom'];

    public function todos()
    {
        // Relation Eloquent : toutes les todos dont categorie_id vaut l'id de cette catégorie
        return $this->hasMany(Todo::class, 'categorie_id');
    }
}
