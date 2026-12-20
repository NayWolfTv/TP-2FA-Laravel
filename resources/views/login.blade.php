@extends('layouts.base')

@section('title', 'Connexion')

@section('content')

<h1 class="mb-4">Connexion</h1>

@include('flash')

<form method="POST" action="/traitementLogin" style="max-width: 520px">
    @csrf

    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input
            type="email"
            class="form-control @error('email') is-invalid @enderror"
            id="email"
            name="email"
            value="{{ old('email') }}"
        />
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label" for="password">Mot de passe</label>
        <input type="password" class="form-control" id="password" name="password" />
    </div>

    <button type="submit" class="btn btn-primary">Se connecter</button>
</form>

<p class="mt-3"><a href="/register">Pas encore de compte ? Inscrivez-vous</a></p>

@endsection
