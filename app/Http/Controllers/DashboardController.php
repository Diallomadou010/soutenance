<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Affiche la vue du tableau de bord
        return view('dashboard.index');
    }
}

