
<h1>Ajouter un produit</h1>

<form method="POST" action="{{ route('stock.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Nom"><br><br>
    <input type="number" name="quantity" placeholder="Quantité"><br><br>

    <button type="submit">Ajouter</button>
</form>