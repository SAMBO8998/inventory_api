<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StockController extends Controller
{
    //view current stock
    public function index(){
        $stock = Product::select(
            'id',
            'category_id',
            'name',
            'sku',
            'price',
            'quantity',
            'low_stock'
        )->get();
        return response()->json([
            'status' => true,
            'data' => $stock
        ]);
    }
    //low stock
    public function lowStock(){
        $stock = Product::select()->whereColumn('quantity', '<=', 'low_stock')
        ->get();
        return response()->json([
            'status' => true,
            'data' => $stock
        ]);
    }
    public function adjustment(Request $request, string $id){
        $product = Product::find($id);
        if(!$product){
            return response()->json([
                'status' => false,
                'message' => 'Product Not Found'
            ], 404);
        }
        $validator = Validator::make($request->all(),[
            'quantity' => 'required|integer|min:0'
        ]);
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => $validator->errors()
            ], 422);
        }
        $product->update([
            'quantity' => $request->quantity
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Stock Adjusted Successfully',
            'data' => $product
        ]);
    }
}
