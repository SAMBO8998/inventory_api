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
    //show() – GET Purchase Detail
    public function show(string $id)
    {
        $showpurchase = Purchase::with([
            'supplier',
            'items.product'
        ])->find($id);
        if(!$showpurchase) {
            return response()->json([
                'status' => false,
                'message' => 'Purchase Not Found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data'  => $showpurchase
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    //PUT: Update Purchase
    public function update(Request $request, string $id)
    {
        $purchase = Purchase::with('items')->find($id);
        if(!$purchase){
            return response()->json([
                'status' => false,
                'message' => 'Purchase Not Found'
            ], 404);
        }
        //Validation
        $validator = Validator::make($request->all(),[
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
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
        $purchase = DB::transaction(function () use ($request,$purchase){
            foreach ($purchase->items as $item){
                $product = Product::where('id', $item->product_id)
                ->lockForUpdate()->firstOrFail();
            if($product->quantity < $item->quantity){
                throw new \Exception(
                    'Not Enough stock to update this purchase'
                );
            }
            $product->decrement('quantity', $item->quantity);
            }
            //Delete old items
            $purchase->items()->delete();
            //Calculate new total
            $total = 0;
            foreach ($request->items as $item){
                $subtotal = $item['quantity'] * $item['unit_price'];
                $total += $subtotal;

                // Create new Purchase item
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal
                ]);

                //Add new stock
                $product = Product::where('id', $item['product_id'])
                ->lockForUpdate()->firstOrFail();
                // $product->increment($item['quantity']);
                $product->update([
                    'quantity' => $item['quantity']
                ]);
         }
            // update purchase information
            $purchase->update([
                'supplier_id' => $request->supplier_id,
                'purchase_date' => $request->purchase_date,
                'total_amount' => $total
            ]);
            return $purchase;
        });
        return response()->json([
            'status' => true,
            'message' => 'Purchase Updated Successfully',
            'data'      => $purchase->fresh()->load('items', 'supplier')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deletepurchase = Purchase::with('items')->find($id);
        if(!$deletepurchase){
            return response()->json([
                'status' => false,
                'message' => 'Purchase Not Found'
            ], 404);
        }
        DB::transaction(function () use ($deletepurchase){
            //delete purchase items
            $deletepurchase->items()->delete();

            //Delete purchase
            $deletepurchase->delete();
        });
        return response()->json([
            'status' => true,
            'message' => 'Purchase Deleted Successfully'
        ]);
    }
}
