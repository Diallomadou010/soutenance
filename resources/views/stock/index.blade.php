@extends('layouts.app')

@section('content')

<h1>Liste du stock</h1>

<a href="{{ route('stock.create') }}">➕ Ajouter</a>
<a href="{{ route('stock.alerts') }}">⚠️ Alertes</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if($stocks->isEmpty())
    <p>Aucun produit</p>
@else
    @foreach($stocks as $stock)
        <p>
            {{ $stock->name }} - {{ $stock->quantity }}

            <a href="{{ route('stock.edit', $stock->id) }}">✏️</a>

            <form action="{{ route('stock.destroy', $stock->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">🗑️</button>
            </form>
        </p>
    @endforeach
@endif