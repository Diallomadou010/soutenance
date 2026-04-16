
@extends('layouts.app')

@section('titre', 'Modifier ' . $product->nom)

@section('contenu')

<div class="page-header">
    <div>
        <h1>Modifier un produit</h1>
        <p>{{ $product->nom }}</p>
    </div>
    <div style="display:flex;gap:8px">
        <a href="{{ route('products.show', $product) }}" class="btn btn-contour">Voir la fiche</a>
        <a href="{{ route('products.index') }}" class="btn btn-contour">← Retour</a>
    </div>
</div>

<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:1.25rem;padding-bottom:12px;border-bottom:1px solid #f3f4f6">
            Informations générales
        </h2>

        <div class="form-grille">
            <div class="form-groupe">
                <label>Nom du produit <span class="requis">*</span></label>
                <input type="text" name="nom" value="{{ old('nom', $product->nom) }}"
                       class="{{ $errors->has('nom') ? 'input-erreur' : '' }}">
                @error('nom') <p class="erreur-champ">{{ $message }}</p> @enderror
            </div>

            <div class="form-groupe">
                <label>Code-barres</label>
                <input type="text" name="code_barre" value="{{ old('code_barre', $product->code_barre) }}">
            </div>
        </div>

        <div class="form-grille">
            <div class="form-groupe">
                <label>Catégorie <span class="requis">*</span></label>
                <select name="categorie_id">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('categorie_id', $product->categorie_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-groupe">
                <label>Unité de vente</label>
                <select name="unite">
                    @foreach(['pièce', 'kg', 'litre', 'sachet', 'carton'] as $u)
                        <option value="{{ $u }}" {{ old('unite', $product->unite) == $u ? 'selected' : '' }}>
                            {{ ucfirst($u) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:1.25rem;padding-bottom:12px;border-bottom:1px solid #f3f4f6">
            Prix
        </h2>

        <div class="form-grille">
            <div class="form-groupe">
                <label>Prix d'achat (FCFA)</label>
                <input type="number" name="prix_achat"
                       value="{{ old('prix_achat', $product->prix_achat) }}" step="1" min="0">
            </div>

            <div class="form-groupe">
                <label>Prix de vente (FCFA)</label>
                <input type="number" name="prix_vente"
                       value="{{ old('prix_vente', $product->prix_vente) }}" step="1" min="0">
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:1.25rem;padding-bottom:12px;border-bottom:1px solid #f3f4f6">
            Stock
        </h2>

        <div class="form-grille">
            <div class="form-groupe">
                <label>Seuil d'alerte</label>
                <input type="number" name="seuil_alerte"
                       value="{{ old('seuil_alerte', $product->stock->seuil_alerte ?? 5) }}" min="0">
            </div>

            <div class="form-groupe">
                <label>Date de péremption</label>
                <input type="date" name="date_peremption"
                       value="{{ old('date_peremption', optional($product->stock->date_peremption)->format('Y-m-d')) }}">
            </div>
        </div>

        @if($product->stock)
        <div style="background:#f9fafb;border-radius:8px;padding:12px;font-size:13px;color:#6b7280;margin-top:4px;">
            Stock actuel : <strong style="color:#1a1a2e">{{ $product->stock->quantite }} {{ $product->unite }}</strong>
            — Pour ajouter du stock, utilise la page
            <a href="{{ route('stock.index') }}" style="color:#1a1a2e">Gestion du stock</a>.
        </div>
        @endif
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
        <a href="{{ route('products.index') }}" class="btn btn-contour">Annuler</a>
        <button type="submit" class="btn btn-succes">✓ Enregistrer les modifications</button>
    </div>

</form>

@endsection
