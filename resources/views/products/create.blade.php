
@extends('layouts.app')

@section('titre', 'Ajouter un produit')

@section('content')

<div class="page-header">
    <div>
        <h1>Ajouter un produit</h1>
        <p>Remplis les informations du nouveau produit</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-contour">← Retour à la liste</a>
</div>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:1.25rem;padding-bottom:12px;border-bottom:1px solid #f3f4f6">
            Informations générales
        </h2>

        <div class="form-grille">
            {{-- Nom du produit --}}
            <div class="form-groupe">
                <label>Nom du produit <span class="requis">*</span></label>
                <input type="text" name="nom" value="{{ old('nom') }}"
                       placeholder="Ex : Lait concentré sucré 410g"
                       class="{{ $errors->has('nom') ? 'input-erreur' : '' }}">
                @error('nom')
                    <p class="erreur-champ">{{ $message }}</p>
                @enderror
            </div>

            {{-- Code-barres --}}
            <div class="form-groupe">
                <label>Code-barres</label>
                <input type="text" name="code_barre" value="{{ old('code_barre') }}"
                       placeholder="Scanner ou saisir manuellement">
            </div>
        </div>

        <div class="form-grille">
            {{-- Catégorie --}}
            <div class="form-groupe">
                <label>Catégorie <span class="requis">*</span></label>
                <select name="categorie_id" class="{{ $errors->has('categorie_id') ? 'input-erreur' : '' }}">
                    <option value="">-- Choisir une catégorie --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')
                    <p class="erreur-champ">{{ $message }}</p>
                @enderror
            </div>

            {{-- Unité --}}
            <div class="form-groupe">
                <label>Unité de vente <span class="requis">*</span></label>
                <select name="unite">
                    <option value="pièce"  {{ old('unite') == 'pièce'  ? 'selected' : '' }}>Pièce</option>
                    <option value="kg"     {{ old('unite') == 'kg'     ? 'selected' : '' }}>Kilogramme (kg)</option>
                    <option value="litre"  {{ old('unite') == 'litre'  ? 'selected' : '' }}>Litre</option>
                    <option value="sachet" {{ old('unite') == 'sachet' ? 'selected' : '' }}>Sachet</option>
                    <option value="carton" {{ old('unite') == 'carton' ? 'selected' : '' }}>Carton</option>
                </select>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:1.25rem;padding-bottom:12px;border-bottom:1px solid #f3f4f6">
            Prix
        </h2>

        <div class="form-grille">
            {{-- Prix d'achat --}}
            <div class="form-groupe">
                <label>Prix d'achat (FCFA) <span class="requis">*</span></label>
                <input type="number" name="prix_achat" value="{{ old('prix_achat') }}"
                       placeholder="0" step="1" min="0"
                       class="{{ $errors->has('prix_achat') ? 'input-erreur' : '' }}">
                @error('prix_achat')
                    <p class="erreur-champ">{{ $message }}</p>
                @enderror
            </div>

            {{-- Prix de vente --}}
            <div class="form-groupe">
                <label>Prix de vente (FCFA) <span class="requis">*</span></label>
                <input type="number" name="prix_vente" value="{{ old('prix_vente') }}"
                       placeholder="0" step="1" min="0"
                       class="{{ $errors->has('prix_vente') ? 'input-erreur' : '' }}"
                       id="prixVente">
                @error('prix_vente')
                    <p class="erreur-champ">{{ $message }}</p>
                @enderror
                {{-- Calcul marge en temps réel --}}
                <p id="marge-info" style="font-size:12px;color:#6b7280;margin-top:4px;"></p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:16px;font-weight:600;margin-bottom:1.25rem;padding-bottom:12px;border-bottom:1px solid #f3f4f6">
            Stock initial
        </h2>

        <div class="form-grille">
            {{-- Quantité initiale --}}
            <div class="form-groupe">
                <label>Quantité en stock</label>
                <input type="number" name="quantite_initiale" value="{{ old('quantite_initiale', 0) }}"
                       min="0" placeholder="0">
            </div>

            {{-- Seuil d'alerte --}}
            <div class="form-groupe">
                <label>Seuil d'alerte (alerte si stock ≤ ce chiffre)</label>
                <input type="number" name="seuil_alerte" value="{{ old('seuil_alerte', 5) }}"
                       min="0" placeholder="5">
            </div>

            {{-- Date de péremption --}}
            <div class="form-groupe">
                <label>Date de péremption</label>
                <input type="date" name="date_peremption" value="{{ old('date_peremption') }}"
                       min="{{ date('Y-m-d') }}">
            </div>

            {{-- Photo --}}
            <div class="form-groupe">
                <label>Photo du produit</label>
                <input type="file" name="photo" accept="image/*">
            </div>
        </div>
    </div>

    {{-- Boutons de soumission --}}
    <div style="display:flex;gap:10px;justify-content:flex-end">
        <a href="{{ route('products.index') }}" class="btn btn-contour">Annuler</a>
        <button type="submit" class="btn btn-succes">✓ Enregistrer le produit</button>
    </div>

</form>


@endsection

@push('scripts')
<script>
    // Calcule et affiche la marge bénéficiaire en temps réel
    const prixAchat  = document.querySelector('input[name="prix_achat"]');
    const prixVente  = document.getElementById('prixVente');
    const margeInfo  = document.getElementById('marge-info');

    function calculerMarge() {
        const achat = parseFloat(prixAchat.value) || 0;
        const vente = parseFloat(prixVente.value) || 0;
        if (achat > 0 && vente > 0) {
            const marge     = vente - achat;
            const pourcent  = ((marge / achat) * 100).toFixed(1);
            const couleur   = marge >= 0 ? '#16a34a' : '#dc2626';
            margeInfo.innerHTML = `<span style="color:${couleur}">
                Marge : ${marge.toLocaleString('fr-FR')} FCFA (${pourcent}%)
            </span>`;
        } else {
            margeInfo.textContent = '';
        }
    }

    prixAchat.addEventListener('input', calculerMarge);
    prixVente.addEventListener('input', calculerMarge);
</script>
@endpush

