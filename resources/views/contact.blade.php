@extends('layouts.base')

@section('title', 'Contact')

@section('content')

<h1 class="mb-4">Contact</h1>

@include('flash')

<form action="/contact" method="post" style="max-width: 640px">
    @csrf

    <div class="mb-3">
        <label class="form-label" for="titre">Titre</label>
        <input type="text" class="form-control" id="titre" name="titre" />
    </div>

    <div class="mb-3">
        <label class="form-label" for="email">Votre adresse mail</label>
        <input type="email" class="form-control" id="email" name="email" />
    </div>

    <div class="mb-3">
        <label class="form-label" for="texte">Votre message</label>
        <textarea class="form-control" id="texte" name="texte" rows="4"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Envoyer</button>
</form>

@endsection
