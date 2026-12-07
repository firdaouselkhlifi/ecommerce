<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background-color: #f9f9f9; }
        .container { max-width: 700px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #ffc107; color: black; }
        a.btn { background: #6c757d; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
        .success { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mon Panier E-commerce</h2>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @php $totalGeneral = 0; @endphp
                @forelse($cart->items as $item)
                    @php
                        $subtotal = $item->product->price * $item->quantity;
                        $totalGeneral += $subtotal;
                    @endphp
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->product->price }} DH</td>
                        <td>
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 50px;">
                                <button type="submit" style="padding:2px 5px;">Modifier</button>
                            </form>
                        </td>
                        <td>{{ $subtotal }} DH</td>
                        <td>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: red; color: white; border:none; padding:5px; cursor:pointer; border-radius:3px;">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">Votre panier est vide.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(isset($cart->items) && $cart->items->count() > 0)
            <h3>Total Général : {{ $totalGeneral }} DH</h3>

            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 15px;">
                @if(auth()->check() && auth()->user()->role === 'user')
                    <form method="POST" action="{{ route('orders.checkout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: #16a34a; color: white; padding: 10px 18px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                            Passer la commande
                        </button>
                    </form>
                @endif

                <form action="{{ route('cart.clear') }}" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: darkred; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer;">
                        Vider le panier
                    </button>
                </form>
            </div>
        @endif

        <br>
        

        
<a href="{{ route('products.index') }}" class="btn">← Retour aux produits</a>


    </div>

</body>
</html>