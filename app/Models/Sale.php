<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'customer_id',
        'sale_date',
        'total_amount',
        'status',
    ];
    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public function items(){
        return $this->hasMany(SaleItem::class, 'sale_id', 'id');
    }
}
