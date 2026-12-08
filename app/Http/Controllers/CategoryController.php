<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //============GET: show all category
    public function index()
    {
        $category = Category::all();
        return response()->json([
            'status' => true,
            'data'  => $category
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    //============POST: Create Category
    public function store(Request $request)
    {
        $create_category = Validator::make($request->all(),[
            'name'  => 'required|string|max:255',
        ]);
        if($create_category->fails()){
            return response()->json([
                'status'    => false,
                'message'   => $create_category->errors()   
            ], 422);
        }
        $category = Category::create([
            'name'  => $request->name
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Category Created Successfully',
            'data'      => $category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    //==========GET showing by ID
    public function show(string $id)
    {
        $showcategory = Category::find($id);
        if(!$showcategory){
            return response()->json([
                'status'    => false,
                'message'   => 'Category Not Found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'data'      => $showcategory
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    //==========PUT : Updated Category
    public function update(Request $request, string $id)
    {
        $updatecategory = Category::find($id);
        if(!$updatecategory){
            return response()->json([
                'status'    => false,
                'message'   => 'Category not Found'
            ], 404);
        }
        $validator = Validator::make($request->all(),[
            'name'  => 'required|string|max:255'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'    => false,
                'message'   => $validator->errors()
            ], 422);
        }
        $updatecategory->update([
            'name'  => $request->name
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Category Updated Successfully',
            'data'      => $updatecategory
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    //========Delete: Delete category
    public function destroy($id)
    {
        $deteletecategory = Category::find($id);
        if(!$deteletecategory){
            return response()->json([
                'status'    => false,
                'message'   => 'Category Not Found',
            ], 404);
        }
        $deteletecategory->delete();
        return response()->json([
            'status'    => true,
            'message'   => "Category deleted Successfully"
        ]);
    }
}
