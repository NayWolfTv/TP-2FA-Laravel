@extends('layouts.base')

@section('title', 'Vérification')

@section('content')

<h1 class="mb-4">Vérification</h1>

<p class="mb-4">
    Un code à 6 chiffres a été généré pour votre compte. Il est valable 10 minutes et ne peut servir qu'une seule fois.
</p>

<form method="POST" action="/verification" style="max-width: 320px">
    @csrf

    <div class="mb-3">
        <label class="form-label" for="code">Code de vérification</label>
        <input
            type="text"
            class="form-control @error('code') is-invalid @enderror"
            id="code"
            name="code"
            inputmode="numeric"
            maxlength="6"
            autocomplete="one-time-code"
        />
        @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Vérifier</button>
</form>

<p class="mt-3 text-muted small">En TP, le code est écrit dans <code>storage/logs/laravel.log</code>.</p>

@endsection
