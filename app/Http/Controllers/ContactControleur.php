<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactControleur extends Controller
{
    public function main()
    {
        return view('contact');
    }

    public function validationFormulaire(Request $request)
    {
        if ($request->titre != '' && $request->email != '' && $request->texte != '' && filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            Contact::create([
                'titre' => $request->titre,
                'email' => $request->email,
                'texte' => $request->texte,
            ]);

            return redirect('/contact')->with('success', 'Votre demande a bien été prise en compte');
        }

        return redirect('/contact')->with('error', 'Votre demande n\'a pas pu être envoyée');
    }
}
