@extends('layouts.app')

@section('title', 'Ventes')

@section('content')

<h2 class="text-xl font-bold mb-4">📊 Historique des ventes</h2>

<div class="bg-white shadow rounded p-4 overflow-x-auto">

<table class="w-full text-sm">

    <thead>
        <tr class="border-b bg-gray-100">
            <th class="p-2 text-left">ID</th>
            <th class="p-2 text-left">Total</th>
            <th class="p-2 text-left">Payé</th>
            <th class="p-2 text-left">Reste</th>
            <th class="p-2 text-left">Paiement</th>
            <th class="p-2 text-left">Statut</th>
            <th class="p-2 text-left">Date</th>
            <th class="p-2 text-left">Action</th>
        </tr>
    </thead>

    <tbody>

    @forelse($sales as $sale)

        @php
            $paid = $sale->paid ?? 0;
            $total = $sale->total ?? 0;
            $reste = $total - $paid;
        @endphp

        <tr class="border-b">
            <td class="p-2">#{{ $sale->id }}</td>

            <td class="p-2">
                {{ number_format($total, 0, ',', ' ') }} FCFA
            </td>

            <td class="p-2">
                {{ number_format($paid, 0, ',', ' ') }} FCFA
            </td>

            <td class="p-2">
                {{ number_format($reste, 0, ',', ' ') }} FCFA
            </td>

            <td class="p-2">
                {{ $sale->payment_method ?? 'cash' }}
            </td>

            <td class="p-2">
                @if($paid >= $total)
                    <span class="text-green-600 font-bold">PAYÉ</span>
                @else
                    <span class="text-red-600 font-bold">CRÉDIT</span>
                @endif
            </td>

            <td class="p-2">
                {{ $sale->created_at->format('d/m/Y H:i') }}
            </td>

            <td class="p-2">
                <a href="{{ route('sales.invoice', $sale->id) }}"
                   class="text-blue-600 hover:underline">
                    Ticket
                </a>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="8" class="text-center p-4 text-gray-500">
                Aucune vente enregistrée
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

</div>

@endsection