<<h1>Produits en alerte</h1>

@if($stocks->isEmpty())
    <p>Aucune alerte</p>
@else
    @foreach($stocks as $stock)
        <p style="color:red;">
            ⚠️ {{ $stock->name }} - {{ $stock->quantity }}
        </p>
    @endforeach
@endif