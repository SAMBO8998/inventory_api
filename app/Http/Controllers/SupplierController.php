<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //===========GET: show all supplier
    public function index()
    {
        $supplier = Supplier::all();
        return response()->json([
            'status'    => true,
            'data'      => $supplier
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    //=========POST: Create supplier
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|unique:suppliers,email',
            'address'   => 'nullable|string'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'    => false,
                'message'   => $validator->errors()
            ], 422);
        }
        $createsupplier = Supplier::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address'   => $request->address
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Supplier Created Successfully',
            'data'  => $createsupplier
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    //==============GET: show supplier by ID
    public function show(string $id)
    {
        $showsupplier = Supplier::find($id);
        if(!$showsupplier){
            return response()->json([
                'status' => false,
                'message'   => 'Supplier not Found',
            ], 404);
        }
        return response()->json([
            'status'    => true,
            'data'  => $showsupplier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // PUT: Update supplier
    public function update(Request $request, string $id)
    {
        $updatesupplier = Supplier::find($id);
        if(!$updatesupplier){
            return response()->json([
                'status'    => false,
                'message'   => 'Supplier Not Found'
            ], 404);
        }
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:suppliers,email,' . $id,
            'address'   => 'nullable|string'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'    =>false,
                'message'   =>$validator->errors()
            ], 422);
        }
            $updatesupplier->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Supplier Updated Successfully',
            'data' => $updatesupplier
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    //=========Delete
    public function destroy(string $id)
    {
        $deletesupplier = Supplier::find($id);
        if(!$deletesupplier){
            return response()->json([
                'status' => false,
                'message' => 'supplier not Found'
            ], 404);
        }
        $deletesupplier->delete();
        return response()->json([
            'status' => true,
            'message'=> 'Supplier Deleted successfully'
        ]);
    }
}
