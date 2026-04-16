<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use App\Models\PaiementCredit;
use Illuminate\Http\Request;

class CreditController extends Controller
{
    // 📋 liste des crédits
    public function index()
    {
        return Credit::with('client', 'paiements')->get();
    }

    // ➕ créer crédit
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'montant_total' => 'required|numeric|min:1',
            'date_limite' => 'nullable|date'
        ]);

        $credit = Credit::create($request->all());

        return response()->json($credit);
    }

    // 👁️ afficher un crédit
    public function show(Credit $credit)
    {
        return $credit->load('client', 'paiements');
    }

    // 💰 ajouter paiement
    public function addPayment(Request $request, Credit $credit)
    {
        $request->validate([
            'montant' => 'required|numeric|min:1'
        ]);

        $payment = PaiementCredit::create([
            'credit_id' => $credit->id,
            'montant' => $request->montant
        ]);

        return response()->json([
            'message' => 'Paiement ajouté',
            'payment' => $payment,
            'reste' => $credit->reste
        ]);
    }

    // ❌ supprimer crédit
    public function destroy(Credit $credit)
    {
        $credit->delete();

        return response()->json(['message' => 'Crédit supprimé']);
    }
}