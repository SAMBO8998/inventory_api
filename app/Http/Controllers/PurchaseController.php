<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchase = Purchase::all();
        return response()->json([
            'status' => true,
            'data'   => $purchase
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // POST: Create Purchase
    
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'supplier_id' => 'required|exists:suppliers,id',
        'purchase_date' => 'required|date',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.unit_price' => 'required|numeric|min:0'
    ]);
    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => $validator->errors()
        ], 422);
    }
    $purchase = DB::transaction(function () use ($request) {
        $total = 0;
        foreach ($request->items as $item) {
            $total += $item['quantity'] * $item['unit_price'];
        }
        $createpurchase = Purchase::create([
            'supplier_id' => $request->supplier_id,
            'purchase_date' => $request->purchase_date,
            'total_amount' => $total,
            'status' => 'received'
        ]);
        foreach ($request->items as $item) {
            $subtotal = $item['quantity'] * $item['unit_price'];
            PurchaseItem::create([
                'purchase_id' => $createpurchase->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $subtotal
            ]);
            $product = Product::where('id', $item['product_id'])
                ->lockForUpdate()
                ->firstOrFail();
            $product->increment('quantity', $item['quantity']);
        }
        return $createpurchase;
    });
    return response()->json([
        'status' => true,
        'message' => 'Purchase Created Successfully',
        'data' => $purchase->load('items', 'supplier')
    ], 201);
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
