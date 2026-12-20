<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Tag;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoControleur extends Controller
{
    public function listTodo()
    {
        $todos = Todo::with('categorie', 'tags')->orderBy('id')->get();
        $categories = Categorie::all();
        $tags = Tag::all();

        return view('todo', [
            'todos' => $todos,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function addTodo(Request $request)
    {
        if ($request->texte == '') {
            return redirect('/todo')->with('error', 'Le texte de la TODO ne peut pas être vide');
        }

        $todo = Todo::create([
            'texte' => $request->texte,
            'categorie_id' => $request->categorie_id ?: null,
        ]);

        $todo->tags()->sync($request->tags ?? []);

        return redirect('/todo')->with('success', 'TODO ajoutée');
    }

    public function terminerTodo($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->termine = true;
        $todo->save();

        return redirect('/todo')->with('success', 'TODO terminée');
    }

    public function supprimerTodo($id)
    {
        $todo = Todo::findOrFail($id);

        if (! $todo->termine) {
            return redirect('/todo')->with('error', 'Impossible de supprimer une TODO qui n\'est pas terminée');
        }

        // Les étiquettes sont dans la table pivot tag_todo : on les détache avant de supprimer la TODO
        $todo->tags()->detach();
        $todo->delete();

        return redirect('/todo')->with('success', 'TODO supprimée');
    }
}
