
@extends('layouts.app')

@section('titre', $product->nom)

@section('contenu')

<div class="page-header">
    <div>
        <h1>{{ $product->nom }}</h1>
        <p>{{ $product->categorie->nom ?? 'Sans catégorie' }} · Code : {{ $product->code_barre ?? 'N/A' }}</p>
    </div>
    <div style="display:flex;gap:8px">
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primaire">Modifier</a>
        <a href="{{ route('products.index') }}" class="btn btn-contour">← Retour</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">

    {{-- Informations produit --}}
    <div class="card">
        <h2 style="font-size:15px;font-weight:600;margin-bottom:1rem">Informations</h2>
        <table style="width:100%;font-size:14px;">
            <tr>
                <td style="color:#6b7280;padding:8px 0;width:40%">Nom</td>
                <td style="font-weight:500">{{ $product->nom }}</td>
            </tr>
            <tr>
                <td style="color:#6b7280;padding:8px 0">Catégorie</td>
                <td><span class="badge badge-gris">{{ $product->categorie->nom ?? '—' }}</span></td>
            </tr>
            <tr>
                <td style="color:#6b7280;padding:8px 0">Unité</td>
                <td>{{ $product->unite }}</td>
            </tr>
            <tr>
                <td style="color:#6b7280;padding:8px 0">Code-barres</td>
                <td style="font-family:monospace">{{ $product->code_barre ?? '—' }}</td>
            </tr>
            <tr>
                <td style="color:#6b7280;padding:8px 0">Statut</td>
                <td>
                    <span class="badge {{ $product->actif ? 'badge-vert' : 'badge-gris' }}">
                        {{ $product->actif ? 'Actif' : 'Archivé' }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- Stock & Prix --}}
    <div>
        <div class="card" style="margin-bottom:1rem">
            <h2 style="font-size:15px;font-weight:600;margin-bottom:1rem">Prix</h2>
            <div style="display:flex;gap:1rem;">
                <div style="flex:1;text-align:center;background:#f9fafb;border-radius:8px;padding:1rem">
                    <div style="font-size:12px;color:#6b7280;margin-bottom:4px">Prix achat</div>
                    <div style="font-size:20px;font-weight:700">{{ number_format($product->prix_achat, 0, ',', ' ') }}</div>
                    <div style="font-size:12px;color:#9ca3af">FCFA</div>
                </div>
                <div style="flex:1;text-align:center;background:#f0fdf4;border-radius:8px;padding:1rem">
                    <div style="font-size:12px;color:#6b7280;margin-bottom:4px">Prix vente</div>
                    <div style="font-size:20px;font-weight:700;color:#16a34a">{{ number_format($product->prix_vente, 0, ',', ' ') }}</div>
                    <div style="font-size:12px;color:#9ca3af">FCFA</div>
                </div>
                <div style="flex:1;text-align:center;background:#fefce8;border-radius:8px;padding:1rem">
                    <div style="font-size:12px;color:#6b7280;margin-bottom:4px">Marge</div>
                    <div style="font-size:20px;font-weight:700;color:#854d0e">
                        {{ number_format($product->prix_vente - $product->prix_achat, 0, ',', ' ') }}
                    </div>
                    <div style="font-size:12px;color:#9ca3af">FCFA</div>
                </div>
            </div>
        </div>

        @if($product->stock)
        <div class="card">
            <h2 style="font-size:15px;font-weight:600;margin-bottom:1rem">Stock</h2>
            <div style="display:flex;gap:1rem;">
                <div style="flex:1;text-align:center;background:#f9fafb;border-radius:8px;padding:1rem">
                    <div style="font-size:12px;color:#6b7280;margin-bottom:4px">En stock</div>
                    <div style="font-size:24px;font-weight:700;color:{{ $product->stock->quantite <= $product->stock->seuil_alerte ? '#dc2626' : '#1a1a2e' }}">
                        {{ $product->stock->quantite }}
                    </div>
                    <div style="font-size:12px;color:#9ca3af">{{ $product->unite }}</div>
                </div>
                <div style="flex:1;text-align:center;background:#f9fafb;border-radius:8px;padding:1rem">
                    <div style="font-size:12px;color:#6b7280;margin-bottom:4px">Seuil alerte</div>
                    <div style="font-size:24px;font-weight:700">{{ $product->stock->seuil_alerte }}</div>
                    <div style="font-size:12px;color:#9ca3af">{{ $product->unite }}</div>
                </div>
            </div>

            @if($product->stock->date_peremption)
            <div style="margin-top:12px;padding:10px 12px;background:#fff7ed;border-radius:8px;font-size:13px;color:#9a3412">
                Date de péremption :
                <strong>{{ $product->stock->date_peremption->format('d/m/Y') }}</strong>
                ({{ $product->stock->date_peremption->diffForHumans() }})
            </div>
            @endif
        </div>
        @endif
    </div>
</div>

@endsection

