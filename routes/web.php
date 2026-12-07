<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::post('/cart/add/{products}', function (\App\Models\Product $products) {
    $imageMap = [
        1 => 'sacroyalcuir.jfif',
        2 => 'bandouliere elegance beige.png',
        3 => 'pochette soireedoe.jfif',
        4 => 'cabas.jfif',
        5 => 'Tumi Sac à dos Celina Medium Bordeaux.jfif',
        6 => 'mini sac classique blanc.jfif',
    ];

    $cart = session()->get('cart', []);
    $id = $products->id;

    if (isset($cart[$id])) {
        $cart[$id]['qty']++;
    } else {
        $cart[$id] = [
            'id' => $id,
            'name' => $products->name,
            'price' => $products->price,
            'image' => $imageMap[$id] ?? 'sacroyalcuir.jfif',
            'qty' => 1,
        ];
    }

    $totalQty = array_sum(array_column($cart, 'qty'));
    session(['cart' => $cart, 'cart_count' => $totalQty]);

    return back();
})->name('cart.add');
Route::get('/categories/{category}/products', [CategoryController::class, 'products'])->name('categories.products');
use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth', 'can:access-admin'])->group(function () {
    Route::get('/admin', function () {
        return 'Welcome to Admin Dashboard!';
    });
});
Route::get('/', function () {
    return redirect('/products');
});
use App\Http\Controllers\AdminController;

Route::middleware(['auth', 'can:access-admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
});
Route::post('/cart/decrease/{id}', function ($id) {
    $cart = session('cart', []);
    if (isset($cart[$id])) {
        if ($cart[$id]['qty'] > 1) {
            $cart[$id]['qty']--;
        } else {
            unset($cart[$id]);
        }
        session(['cart' => $cart]);
    }
    return back();
});

Route::get('/cart/minus/{id}', function ($id) {
    $cart = session('cart', []);
    if (isset($cart[$id])) {
        if ($cart[$id]['qty'] > 1) {
            $cart[$id]['qty']--;
        } else {
            unset($cart[$id]);
        }
        session(['cart' => $cart]);
    }
    return back();
});
Route::get('/admin/products/manage', [ProductController::class, 'manage'])->name('products.manage');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
//Route::resource('admin/users', UserController::class)
    //ss->names('admin.users');
    Route::get('/admin/users/create', [App\Http\Controllers\AdminController::class, 'createUser'])->name('admin.users.create');
Route::post('/admin/users', [App\Http\Controllers\AdminController::class, 'storeUser'])->name('admin.users.store');
Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'usersIndex'])->name('admin.users.index');
Route::delete('/admin/users/{user}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.destroy');
Route::post('/admin/users', [App\Http\Controllers\AdminController::class, 'storeUser'])
    ->middleware('throttle:10,1')
    ->name('admin.users.store');
    Route::middleware('auth')->group(function () {
    Route::post('/commander', [App\Http\Controllers\OrderController::class, 'checkout'])->name('orders.checkout');
});
Route::get('/cart', function () {
    $sessionCart = session()->get('cart', []);
    $items = collect($sessionCart)->map(function ($item, $key) {
        $obj = (object) $item;
        $productId = $obj->product_id ?? $obj->id ?? $key;
        $obj->product = \App\Models\Product::find($productId) ?? (object) [
            'id' => $productId,
            'name' => $obj->name ?? 'Produit',
            'price' => $obj->price ?? 0,
            'image' => $obj->image ?? null,
        ];
        $qty = $obj->quantity ?? $obj->qty ?? 1;
        $obj->quantity = $qty;
        $obj->qty = $qty;
        return $obj;
    });

    $total = $items->sum(fn($item) => ($item->product->price ?? $item->price ?? 0) * $item->quantity);
    $cart = (object) ['items' => $items, 'total' => $total];

    return view('cart.index', compact('cart'));
})->name('cart.index');
Route::match(['put', 'patch', 'post'], '/cart/update/{id}', function ($id) {
    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {
        $qty = max(1, (int) request('quantity', request('qty', 1)));
        $cart[$id]['quantity'] = $qty;
        $cart[$id]['qty'] = $qty;
        session()->put('cart', $cart);
    }
    return back();
})->name('cart.update');
Route::match(['delete', 'post'], '/cart/remove/{id}', function ($id) {
    $cart = session()->get('cart', []);
    unset($cart[$id]);
    session()->put('cart', $cart);
    return back();
})->name('cart.remove');
Route::match(['delete', 'post'], '/cart/clear', function () {
    session()->forget('cart');
    return back();
})->name('cart.clear');