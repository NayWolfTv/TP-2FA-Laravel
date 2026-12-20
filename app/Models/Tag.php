<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['nom'];

    public function todos()
    {
        // Relation Eloquent : table pivot tag_todo, colonne tag_id vers cette étiquette, colonne todo_id vers la TODO
        return $this->belongsToMany(Todo::class, 'tag_todo', 'tag_id', 'todo_id');
    }
}
