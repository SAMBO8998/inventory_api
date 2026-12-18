<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //=============GET: Show all Products
    public function index()
    {
        $product = Product::with('category')->get();
        return response()->json([
            'status'    => true,
            'data'      => $product
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    //==========POST: Create Products
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:255',
            'sku'           => 'required|string|unique:products,sku',
            'price'         => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:0',
            'low_stock'     => 'required|integer|min:0'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'    => false,
                'message'   => $validator->errors()
            ], 422);
        }
        $createproducts = Product::create([
            'category_id'   => $request->category_id,
            'name'          => $request->name,
            'sku'           => $request->sku,
            'price'         => $request->price,
            'quantity'      => $request->quantity,
            'low_stock'     => $request->low_stock
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Product Created Successfully',
            'data'      => $createproducts
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    //=============GET: Show by id
    public function show(string $id)
    {
        $showproducts = Product::find($id);
        if(!$showproducts){
            return response()->json([
                'status'    => false,
                'message'   => 'Products Not Found'
            ], 404);
        }
        return response()->json([
            'status'    => true,
            'data'      => $showproducts
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // //=========Update: Products
    public function update(Request $request, string $id)
    {
        $updateproduct = Product::find($id);
        if(!$updateproduct){
            return response()->json([
                'status'    => false,
                'message'   => 'Product Not Found'
            ], 404);
        }
        $validator = Validator::make($request->all(),[
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:255',
            'sku'           => 'required|string|unique:products,sku,' . $id,
            'price'         => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:0',
            'low_stock'     => 'required|integer|min:0'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'    => false,
                'message'   => $validator->errors()
            ], 422);
        }
        $updateproduct->update([
            'category_id'   => $request->category_id,
            'name'          => $request->name,
            'sku'           => $request->sku,
            'price'         => $request->price,
            'quantity'      => $request->quantity,
            'low_stock'     => $request->low_stock
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Product Updated Successfully',
            'data'      => $updateproduct,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    //==========Delete proucts
    public function destroy(string $id)
    {
        $deleteproduct = Product::find($id);
        if(!$deleteproduct){
            return response()->json([
                'status'    => false,
                'message'   => 'Product Not Found'
            ], 404);
        }
        $deleteproduct->delete();
        return response()->json([
            'status' => true,
            'message'   => "products deleted successfully"
        ]);
    }
}
