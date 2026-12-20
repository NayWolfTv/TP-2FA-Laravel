<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Tag;
use App\Models\Todo;
use App\Models\Utilisateur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Compte de démonstration : jane@doe.com / secret
        Utilisateur::create([
            'name' => 'Jane Doe',
            'email' => 'jane@doe.com',
            'password' => password_hash('secret', PASSWORD_DEFAULT),
        ]);

        // Les catégories et les étiquettes sont créées par database/sql/02_categories_tags.sql
        $todos = [
            ['texte' => 'Réviser le TP Laravel', 'categorie' => 'Études', 'tags' => ['Urgent', 'Perso'], 'termine' => false],
            ['texte' => 'Acheter du café', 'categorie' => 'Courses', 'tags' => [], 'termine' => false],
            ['texte' => 'Préparer la reunion de projet', 'categorie' => 'Travail', 'tags' => [], 'termine' => false],
            ['texte' => 'Ranger le garage', 'categorie' => 'Maison', 'tags' => [], 'termine' => false],
            ['texte' => 'Ancienne TODO sans catégorie', 'categorie' => null, 'tags' => [], 'termine' => true],
            ['texte' => 'Rendre le TP pivot', 'categorie' => 'Travail', 'tags' => ['Urgent', 'Pro'], 'termine' => false],
        ];

        foreach ($todos as $ligne) {
            $todo = Todo::create([
                'texte' => $ligne['texte'],
                'termine' => $ligne['termine'],
                'categorie_id' => $ligne['categorie']
                    ? Categorie::where('nom', $ligne['categorie'])->value('id')
                    : null,
            ]);

            $todo->tags()->sync(
                Tag::whereIn('nom', $ligne['tags'])->pluck('id')->all()
            );
        }
    }
}
