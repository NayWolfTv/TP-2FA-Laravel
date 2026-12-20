<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthentificationControleur extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function traitementRegister(Request $request)
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:utilisateurs,email'],
            'password' => ['required', 'string'],
        ]);

        // On stocke le HASH du mot de passe, jamais le mot de passe en clair
        Utilisateur::create([
            'name' => $donnees['name'],
            'email' => $donnees['email'],
            'password' => password_hash($donnees['password'], PASSWORD_DEFAULT),
        ]);

        return redirect('/login')->with('success', 'Votre compte a été créé, vous pouvez vous connecter');
    }

    public function traitementLogin(Request $request)
    {
        $email = $request->input('email');
        $mdp = $request->input('password');

        $utilisateur = Utilisateur::where('email', $email)->first();

        // Email inconnu ou mauvais mot de passe : volontairement le même message
        if (! $utilisateur || ! password_verify($mdp, $utilisateur->password)) {
            return redirect('/login')
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiants incorrects']);
        }

        // Mot de passe correct : on génère un code, l'utilisateur n'est PAS encore connecté
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $utilisateur->two_factor_code = $code;
        $utilisateur->two_factor_expires_at = now()->addMinutes(10);
        $utilisateur->save();

        // « Envoi » du code : en TP il est écrit dans le fichier de log
        Log::info("Code 2FA pour {$utilisateur->email} : {$code}");

        $request->session()->put('2fa_id', $utilisateur->id);
        $request->session()->put('2fa_code', $code);

        return redirect('/verification');
    }

    public function showVerification(Request $request)
    {
        // Pas de code en session : l'étape du mot de passe n'a pas été passée
        if (! $request->session()->has('2fa_code')) {
            return redirect('/login');
        }

        return view('verification');
    }

    public function verification(Request $request)
    {
        // L'utilisateur en cours de connexion, retrouvé grâce à l'id gardé en session
        $utilisateur = Utilisateur::find($request->session()->get('2fa_id'));

        // Le code saisi doit être celui de la session, et ne pas être expiré
        $codeValide = $utilisateur
            && $request->input('code') === $request->session()->get('2fa_code')
            && now()->lt($utilisateur->two_factor_expires_at);

        if (! $codeValide) {
            return redirect('/verification')->withErrors(['code' => 'Code invalide ou expiré']);
        }

        // 1. Usage unique : le code est invalidé en base…
        $utilisateur->two_factor_code = null;
        $utilisateur->two_factor_expires_at = null;
        $utilisateur->save();

        // 2. … et retiré de la session
        $request->session()->forget(['2fa_id', '2fa_code']);

        // 3. Le mot de passe ET le code sont validés : on ouvre enfin la session
        Auth::login($utilisateur);
        // Nouvel identifiant de session (protection contre la fixation de session)
        $request->session()->regenerate();

        // 4. Direction la TODO List
        return redirect('/')->with('success', "Bienvenue {$utilisateur->email} !");
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}
