@extends('layouts.app')

@section('title', 'Facture')

@section('content')

<div class="max-w-md mx-auto bg-white p-4 shadow rounded">

    {{-- HEADER --}}
    <div class="text-center border-b pb-2">
        <h1 class="text-xl font-bold">🛒 LOOMON SUPERMARKET</h1>
        <p class="text-sm">Reçu d'achat</p>
    </div>

    {{-- INFOS FACTURE --}}
    <div class="text-sm mt-3 space-y-1">
        <p><strong>Facture :</strong> #{{ $sale->id }}</p>
        <p><strong>Date :</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Client :</strong> {{ $sale->customer->name ?? 'Client comptoir' }}</p>
        <p><strong>Caissier :</strong> {{ $sale->user->name ?? 'N/A' }}</p>
    </div>

    <hr class="my-3">

    {{-- PRODUITS --}}
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b">
                <th class="text-left">Produit</th>
                <th class="text-center">Qté</th>
                <th class="text-center">Prix</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sale->items ?? [] as $item)
            <tr class="border-b">
                <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-center">{{ number_format($item->price, 0, ',', ' ') }}</td>
                <td class="text-right">
                    {{ number_format($item->quantity * $item->price, 0, ',', ' ') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr class="my-3">

    {{-- TOTAL --}}
    <div class="text-right space-y-1">
        <p><strong>Total :</strong> {{ number_format($sale->total, 0, ',', ' ') }} FCFA</p>
        <p><strong>Payé :</strong> {{ number_format($sale->paid ?? 0, 0, ',', ' ') }} FCFA</p>
        <p>
            <strong>Reste :</strong>
            {{ number_format(($sale->total - ($sale->paid ?? 0)), 0, ',', ' ') }} FCFA
        </p>
    </div>

    {{-- STATUT --}}
    <div class="mt-3 text-center">
        @if(($sale->paid ?? 0) >= $sale->total)
            <span class="text-green-600 font-bold">✔ PAYÉ</span>
        @else
            <span class="text-red-600 font-bold">⚠ CRÉDIT</span>
        @endif
    </div>

    <hr class="my-3">

    {{-- FOOTER --}}
    <div class="text-center text-xs text-gray-500">
        <p>Merci pour votre achat 🙏</p>
        <p>Loomon Superette</p>
    </div>

</div>

{{-- PRINT --}}
<div class="max-w-md mx-auto mt-4 text-center">

    <button onclick="window.print()"
            class="bg-blue-600 text-white px-4 py-2 rounded">
        🖨 Imprimer reçu
    </button>

</div>

@endsection