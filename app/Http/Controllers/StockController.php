<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
   public function index()
{
    $stocks = Stock::all();
    return view('stock.index', compact('stocks'));
}

public function create()
{
    return view('stock.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'quantity' => 'required|integer',
    ]);

    Stock::create($request->all());

    return redirect()->route('stock.index')->with('success', 'Produit ajouté');
}

public function edit(Stock $stock)
{
    return view('stock.edit', compact('stock'));
}

public function update(Request $request, Stock $stock)
{
    $request->validate([
        'name' => 'required',
        'quantity' => 'required|integer',
    ]);

    $stock->update($request->all());

    return redirect()->route('stock.index')->with('success', 'Produit modifié');
}

public function destroy(Stock $stock)
{
    $stock->delete();

    return redirect()->route('stock.index')->with('success', 'Produit supprimé');
}

public function alerts()
{
    $stocks = Stock::where('quantity', '<=', 5)->get();

    return view('stock.alerts', compact('stocks'));
}

}