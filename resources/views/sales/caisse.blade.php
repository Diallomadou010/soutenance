@extends('layouts.app')

@section('title', 'Caisse')

@section('content')

<h2 class="text-xl font-bold mb-4">🛒 Caisse POS</h2>

{{-- AJOUT PRODUIT --}}
<form method="POST" action="{{ route('sales.add') }}" class="flex gap-2">
    @csrf
    <input type="number" name="id" placeholder="ID produit"
           class="border p-2 w-full" required>

    <button class="bg-blue-500 text-white px-4 py-2">
        Ajouter
    </button>
</form>

{{-- PANIER --}}
<div class="mt-6 bg-white p-4 shadow">

    <h3 class="font-bold mb-2">🧾 Panier</h3>

    @php $total = 0; @endphp

    @forelse($cart ?? [] as $id => $item)

        @php $total += $item['price'] * $item['qty']; @endphp

        <div class="flex justify-between border-b py-1">
            <span>
                {{ $item['name'] }} (x{{ $item['qty'] }})
            </span>

            <span>
                {{ $item['price'] * $item['qty'] }} FCFA
            </span>

            <form method="POST" action="{{ route('sales.remove') }}">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                <button class="text-red-500">✖</button>
            </form>
        </div>

    @empty
        <p class="text-gray-500">Panier vide</p>
    @endforelse

    <hr class="my-2">

    <div class="font-bold">
        Total: {{ $total }} FCFA
    </div>

</div>

{{-- PAIEMENT --}}
<form method="POST" action="{{ route('sales.pay') }}" class="mt-4">
    @csrf

    <button class="bg-green-500 text-white px-4 py-2">
        💳 Payer & Générer facture
    </button>
</form>

@endsection