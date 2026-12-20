@extends('layouts.base')

@section('title', 'Ma TODO List')

@section('content')

<style>
  /* Sur petits écrans, chaque ligne du tableau devient une carte empilée */
  @media (max-width: 767.98px) {
    .todo-table {
      border: 0;
      margin-top: 1rem !important;
    }
    .todo-table thead {
      display: none;
    }
    .todo-table tbody tr {
      display: block;
      margin-bottom: .75rem;
      padding: .35rem .85rem .6rem;
      border: 1px solid #dee2e6;
      border-radius: .5rem;
      background-color: #fff !important;
    }
    .todo-table tbody td {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      padding: .35rem 0;
      border: 0;
      text-align: right;
    }
    .todo-table tbody td::before {
      content: attr(data-label);
      font-weight: 600;
      color: #495057;
      text-align: left;
    }
    .todo-table tbody td.todo-id {
      display: none;
    }
    .todo-table tbody td.todo-texte {
      font-size: 1.05rem;
      font-weight: 600;
      color: #212529;
    }
    .todo-table tbody td.todo-etiquettes:not(:has(.badge)) {
      display: none;
    }
    .todo-table tbody td.todo-actions {
      display: block;
      padding-top: .6rem;
      text-align: left;
      white-space: normal !important;
    }
    .todo-table tbody td.todo-actions::before {
      display: none;
    }
    .todo-table tbody td.todo-actions form {
      display: block !important;
    }
    .todo-table tbody td.todo-actions .btn {
      width: 100%;
      margin-top: .4rem;
    }
  }
</style>

<h1 class="mb-4">Ma TODO List</h1>

@include('flash')

<form action="/todo" method="post" class="mb-2">
    @csrf
    <div class="row g-2">
        <div class="col-12 col-lg">
            <input
                type="text"
                name="texte"
                class="form-control form-control-lg"
                placeholder="Que devez-vous faire ?"
            />
        </div>
        <div class="col-12 col-sm-6 col-lg-auto">
            <select name="categorie_id" class="form-select form-select-lg">
                <option value="">Sans catégorie</option>
                @foreach($categories as $uneCategorie)
                <option value="{{ $uneCategorie->id }}">{{ $uneCategorie->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-sm-6 col-lg-auto">
            <button type="submit" class="btn btn-primary btn-lg w-100 px-4">Ajouter</button>
        </div>
    </div>

    <div class="mt-2">
        @foreach($tags as $unTag)
        <div class="form-check form-check-inline">
            <input
                class="form-check-input"
                type="checkbox"
                name="tags[]"
                value="{{ $unTag->id }}"
                id="tag{{ $unTag->id }}"
            />
            <label class="form-check-label" for="tag{{ $unTag->id }}">{{ $unTag->nom }}</label>
        </div>
        @endforeach
    </div>
</form>

<div class="table-responsive">
<table class="table table-striped align-middle mt-4 todo-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Texte</th>
            <th>Catégorie</th>
            <th>Étiquettes</th>
            <th>État</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($todos as $uneTodo)
        <tr>
            <td data-label="#" class="todo-id">{{ $uneTodo->id }}</td>
            <td data-label="Texte" class="todo-texte">{{ $uneTodo->texte }}</td>
            <td data-label="Catégorie">{{ $uneTodo->categorie?->nom ?? 'Sans catégorie' }}</td>
            <td data-label="Étiquettes" class="todo-etiquettes">
                <span class="d-inline-flex flex-wrap gap-1">
                    @foreach($uneTodo->tags as $unTag)
                    <span class="badge bg-secondary">{{ $unTag->nom }}</span>
                    @endforeach
                </span>
            </td>
            <td data-label="État">
                @if($uneTodo->termine)
                <span class="badge bg-success">Terminée</span>
                @else
                <span class="badge bg-secondary">En cours</span>
                @endif
            </td>
            <td data-label="Actions" class="todo-actions text-nowrap">
                @if(!$uneTodo->termine)
                <form action="/todo/{{ $uneTodo->id }}/terminer" method="post" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">Terminer</button>
                </form>
                @endif
                <form action="/todo/{{ $uneTodo->id }}/supprimer" method="post" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection
