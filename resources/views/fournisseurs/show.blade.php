@extends('layout.app')

@section('content')
<h2>📦 {{ $fournisseur->nom }}</h2>

<p><b>Téléphone:</b> {{ $fournisseur->telephone }}</p>
<p><b>Adresse:</b> {{ $fournisseur->adresse }}</p>

<hr>

<h4>📦 Produits fournis</h4>

<table class="table">
    <tr>
        <th>Produit</th>
        <th>Prix</th>
    </tr>

    @foreach($fournisseur->produits as $p)
    <tr>
        <td>{{ $p->nom }}</td>
        <td>{{ $p->prix }}</td>
    </tr>
    @endforeach
</table>
@endsection