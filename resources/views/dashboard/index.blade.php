@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Produits</p>
        <h2 class="text-2xl font-bold">0</h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Ventes aujourd’hui</p>
        <h2 class="text-2xl font-bold">0 FCFA</h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Stock faible</p>
        <h2 class="text-2xl font-bold text-red-500">0</h2>
    </div>

</div>

@endsection