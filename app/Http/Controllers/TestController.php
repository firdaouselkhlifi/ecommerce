<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;

class TestController extends Controller
{
    
        public function index()
    {
       // 1. Récupérer un panier (Cart ID = 1)
        $cart = \App\Models\Cart::find(1);

        // Ila ma-lqach panier f la base de données
        if (!$cart) {
            return response()->json([
                'message' => 'Aucun panier trouvé dans la base de données (Cart ID = 1).'
            ]);
        }

        // Ila lqah, y-ḥseb le total
        $total = $cart->getTotalPrice();

        return response()->json([
            'cart_id' => $cart->id,
            'total_price' => $total
        ]);
    }
    }
