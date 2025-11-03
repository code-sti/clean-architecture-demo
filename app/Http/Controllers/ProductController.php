<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json($this->productService->getAllProducts());
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:1'
        ]);

        $product = $this->productService->createProduct($validated);

        return response()->json($product, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($this->productService->getProductById($product->id));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'string|max:100',
            'price' => 'numeric|min:1',
            'description' => 'nullable|string',
        ]);

        return response()->json($this->productService->updateProduct($product->id, $validated));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product->id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
