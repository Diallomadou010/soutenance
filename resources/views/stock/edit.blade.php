
<h1>Modifier</h1>

<form method="POST" action="{{ route('stock.update', $stock->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $stock->name }}"><br><br>
    <input type="number" name="quantity" value="{{ $stock->quantity }}"><br><br>

    <button type="submit">Modifier</button>
</form>