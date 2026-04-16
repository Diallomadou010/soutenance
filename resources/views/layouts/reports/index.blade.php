@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">Rapports</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <div class="bg-white p-4 rounded shadow">
        📊 Ventes du jour
    </div>

    <div class="bg-white p-4 rounded shadow">
        🔥 Top produits
    </div>

    <div class="bg-white p-4 rounded shadow">
        📉 Analyse stock
    </div>

</div>

@endsection