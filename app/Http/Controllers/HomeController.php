<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            // Si l'utilisateur est admin, rediriger vers le dashboard
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // Sinon, rediriger vers la boutique
            return redirect()->route('utilisateur.produits.index');
        }
        return redirect()->route('login');
    }
}
