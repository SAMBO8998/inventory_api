<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sale = Sale::with([
            'customer',
            'items.product'
        ])->get();
        return response()->json([
            'status' => true,
            'data' => $sale
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    //============POST: Create Sale (ដកស្តុក)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0'
        ]);
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => $validator->errors()
            ], 422);
        }
        try {
            $sale =DB::transaction(function () use ($request){
                $total = 0;
                foreach ($request->items as $item){
                    $total += $item['quantity'] * $item['unit_price'];
                }
                $createsale = Sale::create([
                    'customer_id' => $request->customer_id,
                    'sale_date' => $request->sale_date,
                    'total_amount' => $total,
                    'status' => 'completed'
                ]);
                foreach ($request->items as $item){
                    $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()->firstOrFail();
                    if($product->quantity < $item['quantity']){
                        throw new \Exception(
                            'Not Enough Stock for Product:' . $product->name
                        );
                    }
                    $subtotal = $item['quantity'] * $item['unit_price'];
                    SaleItem::create([
                        'sale_id' => $createsale->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $subtotal
                    ]);
                    $product->decrement('quantity', $item['quantity']);
                }
                return $createsale;
            });
            return response()->json([
                'status' => true,
                'message' => "Sale Created Successfully",
                'data' => $sale->load('items.product','customer')
            ], 201);
        } catch (\Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sale = Sale::with([
            'customer',
            'items.product'
        ])->find($id);
        if(!$sale){
            return response()->json([
                'status' => false,
                'message' => 'Sale Not Found'
            ]);
        }
        return response()->json([
            'status' => true,
            'data' => $sale
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sale = Sale::with('items')->find($id);
        if(!$sale){
            return response()->json([
                'status' => false,
                'message' => 'Sale Not Found'
            ], 404);
        }
        $validator = Validator::make($request->all(),[
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0'
        ]);
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => $validator->errors()
            ]);
        }
        try {
            $sale = DB::transaction(function () use ($request,$sale){
                //restore old stock
                foreach ($sale->items as $item){
                    $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()->firstOrFail();
                    $product->increment('quantity', $item->quantity);
                }
                //delete old items
                $sale->items()->delete();
                //create new item and calculate total
                $total = 0;
                foreach($request->items as $item){
                    $product = Product::where('id',$item['product_id'])
                    ->lockForUpdate()->firstOrFail();
                    if($product->quantity < $item['quantity']){
                        throw new \Exception(
                            'Not enough Stock for Product:' . $product->name
                        );
                    }
                    $subtotal = $item['quantity'] * $item['unit_price'];
                    $total += $subtotal;
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $subtotal
                    ]);
                    $product->decrement('quantity', $item['quantity']);
                }
                    //update sale information
                    $sale->update([
                        'customer_id' => $request->customer_id,
                        'sale_date' => $request->sale_date,
                        'total_amount' => $total
                    ]);
                    return $sale;
                });
                return response()->json([
                    'status' => true,
                    'message' => 'Sale Updated Successfully',
                    'data' => $sale->fresh()->load('items.product','customer')
                ]);
        } catch (\Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sale = Sale::with('items')->find($id);
        if(!$sale){
            return response()->json([
                'status' => false,
                'message' => 'Sale Not Found'
            ], 404);
        }
        DB::transaction(function () use ($sale){
            //Restore old stock
            foreach ($sale->items as $item){
                $product = Product::where('id', $item->product_id)
                ->lockForUpdate()->firstOrFail();
                $product->increment('quantity', $item->quantity);
            }
            //delete sale Item
            $sale->items()->delete();
            //delete sale
            $sale->delete();

        });

        return response()->json([
            'status' => true,
            'message' => 'Sale Deleted Successfully'
        ]);
    }
}
