@extends('layout.app')

@section('content')
<h2>📈 Rapport des ventes</h2>

<table class="table table-striped">
    <tr>
        <th>Date</th>
        <th>Client</th>
        <th>Montant</th>
    </tr>

    @foreach($ventes as $vente)
    <tr>
        <td>{{ $vente->created_at }}</td>
        <td>{{ $vente->client->nom ?? 'N/A' }}</td>
        <td>{{ $vente->montant_total }}</td>
    </tr>
    @endforeach
</table>

<h4>Total: {{ $ventes->sum('montant_total') }}</h4>
@endsection