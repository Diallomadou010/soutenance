@extends('layout.app')

@section('content')
<h2>💳 Rapport des crédits</h2>

<table class="table table-bordered">
    <tr>
        <th>Client</th>
        <th>Total</th>
        <th>Payé</th>
        <th>Reste</th>
    </tr>

    @foreach($credits as $credit)
    <tr>
        <td>{{ $credit->client->nom }}</td>
        <td>{{ $credit->montant_total }}</td>
        <td>{{ $credit->montant_paye }}</td>
        <td>{{ $credit->reste }}</td>
    </tr>
    @endforeach
</table>
@endsection