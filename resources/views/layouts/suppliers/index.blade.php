@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">Fournisseurs</h1>

<div class="bg-white rounded shadow">

    <table class="w-full text-sm">

        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="p-3">Nom</th>
                <th class="p-3">Téléphone</th>
            </tr>
        </thead>

        <tbody>

            <tr class="border-t">
                <td class="p-3">Fournisseur A</td>
                <td class="p-3">0554757936</td>
            </tr>

        </tbody>

    </table>

</div>

@endsection