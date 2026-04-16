<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /* =========================
        INDEX (HISTORIQUE)
    ========================= */
    public function index()
    {
        $sales = Sale::latest()->get();
        return view('sales.index', compact('sales'));
    }

    /* =========================
        CAISSE (POS)
    ========================= */
    public function caisse()
    {
        $products = Product::all();
        $cart = session()->get('cart', []);

        return view('sales.caisse', compact('products', 'cart'));
    }

    /* =========================
        AJOUT PANIER
    ========================= */
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->id);

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1
            ];
        }

        session()->put('cart', $cart);

        return back();
    }

    /* =========================
        SUPPRIMER ITEM
    ========================= */
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        unset($cart[$request->id]);

        session()->put('cart', $cart);

        return back();
    }

    /* =========================
        PAIEMENT (CRÉER VENTE)
    ========================= */
    public function pay(Request $request)
    {
        $cart = session()->get('cart', []);

        if (!$cart) {
            return back();
        }

        $total = collect($cart)
            ->sum(fn($item) => $item['price'] * $item['qty']);

        $sale = Sale::create([
            'total' => $total,
            'paid' => $total,
            'payment_method' => 'cash',
            'status' => 'paid'
        ]);

        foreach ($cart as $productId => $item) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $productId,
                'quantity' => $item['qty'],
                'price' => $item['price']
            ]);
        }

        session()->forget('cart');

        return redirect()->route('sales.invoice', $sale->id);
    }

    /* =========================
        FACTURE
    ========================= */
    public function invoice($id)
    {
        $sale = Sale::with('items.product')->findOrFail($id);

        return view('sales.invoice', compact('sale'));
    }

    /* =========================
        CRUD OPTIONNEL
    ========================= */
    public function create()
    {
        $products = Product::all();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        // optionnel
    }

    public function edit(Sale $sale)
    {
        return view('sales.edit', compact('sale'));
    }

    public function update(Request $request, Sale $sale)
    {
        // optionnel
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index');
    }
}