<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        // Hna kat-s-e-j-j-e-l la commande o kat-k-h-w-i l-panier
        session()->forget('cart');

        return redirect()->back()->with('success', 'Votre commande a bien été enregistrée.');
    }
}