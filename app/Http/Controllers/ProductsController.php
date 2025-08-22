<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Products::get();
        return response()->json([
            'message' => 'List Of Products',
            'products' => $products
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request, products $product)
    {



        $product = new Products;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path; // 'products/filename.jpg'
        } else {
            $product->image = null;
        }
        $product->company = $request->company;
        $product->item_name = $request->item_name;
        $product->original_price = $request->original_price;
        $product->current_price = $request->current_price;
        $product->discount_percentage = $request->discount_percentage;
        $product->return_period = $request->return_period;
        $product->delivery_date = $request->delivery_date;
        $product->rating = $request->rating;
        $product->save();

        return response()->json([
            'message' => 'New  Product Added',
            'products' => $product
        ], 200);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $product = Products::find($id);
        return response()->json([
            'message' => 'Single Product',
            'products' => $product
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, products $product)
    {
        //


        if ($request->hasFile('image')) {
            // Optionally delete old image
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // Store new image
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }



        $product->company = $request->company ?? $product->company;
        $product->item_name = $request->item_name ?? $product->item_name;
        $product->original_price = $request->original_price ?? $product->original_price;
        $product->current_price = $request->current_price ?? $product->current_price;
        $product->discount_percentage = $request->discount_percentage ?? $product->discount_percentage;
        $product->return_period = $request->return_period ?? $product->return_period;
        $product->delivery_date = $request->delivery_date ?? $product->delivery_date;
        $product->rating = $request->rating ?? $product->rating;
        $product->save();

        return response()->json([
            'message' => 'Product Updated',
            'products' => $product
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(products $product)
    {
        //
        return response()->json([
            'message' => 'Product Deleted',
            'products' => $product->delete()
        ], 200);
    }
}
