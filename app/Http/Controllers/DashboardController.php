<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        //total Product
        $totalproduct = Product::count();
        
        //total sale
        $totalsale = Sale::count();

        //total Purchase
        $totalpurchase = Purchase::count();

        //total revenue
        $totalrevenue = Sale::sum('total_amount');

        return response()->json([
            'status' => true,
            'data' => [
                'total_products' => $totalproduct,
                'total_sales'  => $totalsale,
                'total_purchase' => $totalpurchase,
                'total_revenue' => $totalrevenue
            ]
        ]);
    }
}
