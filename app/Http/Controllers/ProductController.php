<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Stock;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Afficher la liste des produits
     */
    public function index(Request $request)
    {
        $query = Product::with(['categorie', 'stock'])
            ->where('actif', true);

        if ($request->filled('recherche')) {
            $terme = $request->recherche;

            $query->where(function ($q) use ($terme) {
                $q->where('nom', 'like', "%{$terme}%")
                  ->orWhere('code_barre', 'like', "%{$terme}%");
            });
        }

        $produits = $query->latest()
            ->paginate(20)
            ->withQueryString();

        return view('products.index', compact('produits'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Enregistrer un produit + stock initial
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
            'categorie_id' => 'required|exists:categories,id',
            'unite' => 'nullable|string|max:50',
            'code_barre' => 'nullable|string|max:100',
            'quantite_initiale' => 'nullable|numeric',
            'seuil_alerte' => 'nullable|numeric',
        ]);

        $produit = Product::create([
            'nom' => $request->nom,
            'code_barre' => $request->code_barre,
            'categorie_id' => $request->categorie_id,
            'prix_achat' => $request->prix_achat,
            'prix_vente' => $request->prix_vente,
            'unite' => $request->unite,
            'actif' => true
        ]);

        Stock::create([
            'product_id' => $produit->id,
            'quantite' => $request->quantite_initiale ?? 0,
            'seuil_alerte' => $request->seuil_alerte ?? 5
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit ajouté avec succès');
    }

    /**
     * Modifier un produit
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
        ]);

        $product->update([
            'nom' => $request->nom,
            'prix_achat' => $request->prix_achat,
            'prix_vente' => $request->prix_vente,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit modifié');
    }

    /**
     * Supprimer un produit
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit supprimé');
    }
}