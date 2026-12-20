<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['texte', 'termine', 'categorie_id'];

    protected $casts = [
        'termine' => 'boolean',
    ];

    public function categorie()
    {
        // Relation Eloquent : la colonne categorie_id de todos pointe vers l'id de categories
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function tags()
    {
        // Relation Eloquent : table pivot tag_todo, colonne todo_id vers cette TODO, colonne tag_id vers l'étiquette
        return $this->belongsToMany(Tag::class, 'tag_todo', 'todo_id', 'tag_id');
    }
}
