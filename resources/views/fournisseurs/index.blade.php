@extends('layout.app')

@section('content')
<h2>📦 Fournisseurs</h2>

<a href="/fournisseurs/create" class="btn btn-success mb-3">Ajouter Fournisseur</a>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Téléphone</th>
        <th>Adresse</th>
        <th>Action</th>
    </tr>

    @foreach($fournisseurs as $f)
    <tr>
        <td>{{ $f->nom }}</td>
        <td>{{ $f->telephone }}</td>
        <td>{{ $f->adresse }}</td>
        <td>
            <a href="/fournisseurs/{{ $f->id }}" class="btn btn-info">Voir</a>
        </td>
    </tr>
    @endforeach
</table>
@endsection