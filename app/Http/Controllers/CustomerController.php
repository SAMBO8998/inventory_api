<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer = Customer::all();
        return response()->json([
            'status' => true,
            'data'  => $customer
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // POST: Create customer
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|unique:customers,email',
            'address'   => 'nullable|string'
        ]);

        if($validator->fails()){
            return response()->json([
                'status'    => false,
                'message'   => $validator->errors()
            ], 422);
        }
        $createcustomer = Customer::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address'   => $request->address
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Customer Created Successfully',
            'data'      => $createcustomer
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    // GET: Show customer by ID
    public function show(string $id)
    {
        $showcustomer = Customer::find($id);
        if(!$showcustomer){
            return response()->json([
                'status'    => false,
                'message'   => 'Customer Not Found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data'  => $showcustomer
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // PUT: Update customer
    public function update(Request $request, string $id)
    {
        $updatecustomer = Customer::find($id);
        if(!$updatecustomer){
            return response()->json([
                'status'    => false,
                'message'   => 'Customer Not Found'
            ], 404);
        }
        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|unique:customers,email,' . $id,
            'address' => 'nullable|string'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'    => false,
                'message'   => $validator->errors()
            ], 422);
        }
        $updatecustomer->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Customer Updated Successfully',
            'data' => $updatecustomer
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
     // DELETE: Delete customer
    public function destroy(string $id)
    {
        $deletecustomer = Customer::find($id);
        if(!$deletecustomer){
            return response()->json([
                'status' => false,
                'message' => 'Customer Not Found',
            ], 404);
        }
        $deletecustomer->delete();
            return response()->json([
                'status' => true,
                'message' => 'Customer Deleted Successfully'
        ]);
    }
}
