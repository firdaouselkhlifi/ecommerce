namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // 1. Afficher le panier
    public function index()
    {
        // Pour simplifier, on prend le premier panier ou on en crée un
        $cart = Cart::firstOrCreate(['id' => 1]); 
        return view('cart.index', compact('cart'));
    }

    // 2. Ajouter un produit au panier
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrCreate(['id' => 1]);

        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Produit ajouté au panier !');
    }

    // 3. Supprimer une ligne du panier
    public function remove($id)
    {
        CartItem::where('id', $id)->delete();
        return redirect()->route('cart.index')->with('success', 'Produit retiré du panier.');
    }

    // 4. Vider le panier
    public function clear()
    {
        $cart = Cart::firstOrCreate(['id' => 1]);
        $cart->items()->delete();
        return redirect()->route('cart.index')->with('success', 'Panier vidé.');
    }

    // 5. Modifier la quantité
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::findOrFail($id);
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', 'Quantité mise à jour.');
    }
}