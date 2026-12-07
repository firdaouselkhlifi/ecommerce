<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
class ProductApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get(); 
    
    return response()->json([
        'success' => true,
        'data' => $products
    ]);
}
        
    

    /**
     * Show the form for creating a new resource.
     */
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // 1. Validation dyal les données
    $validatedData = $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'nullable|string',
        'price'       => 'required|numeric',
        'stock'       => 'required|integer',
        'category_id' => 'required|exists:categories,id',
    ]);

    // 2. Création dyal l-produit
    $product = Product::create($validatedData);

    // 3. Return JSON avec Status 201
    return response()->json([
        'success' => true,
        'message' => 'Produit créé avec succès',
        'data'    => $product
    ], 201);
}

    /**
     * Display the specified resource.
     */
    
        public function show($id)
{
    $product = Product::find($id);

    // Vérification dyal cas 404
    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Produit non trouvé'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $product
    ], 200);
}
    

    /**
     * Show the form for editing the specified resource.
     */
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    
    $product = Product::findOrFail($id);

   
    $validatedData = $request->validate([
        'name'        => 'sometimes|required|string|max:255',
        'description' => 'nullable|string',
        'price'       => 'sometimes|required|numeric',
        'stock'       => 'sometimes|required|integer',
        'category_id' => 'sometimes|required|exists:categories,id',
    ]);

    
    $product->update($validatedData);

    
    return response()->json([
        'success' => true,
        'message' => 'Produit mis à jour avec succès',
        'data'    => $product
    ], 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    
    $product = Product::findOrFail($id);

    
    $product->delete();

    
    return response()->json([
        'success' => true,
        'message' => 'Produit supprimé avec succès'
    ], 200);
}
}
