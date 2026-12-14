<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price'         => 'decimal:2',
        'item_discount' => 'decimal:2',
        'watt'          => 'decimal:2',
        'line_total'    => 'decimal:2',
    ];

    
    public function purchase() { return $this->belongsTo(Purchase::class); }
    public function product()  { return $this->belongsTo(Product::class); }
    public function variant()  { return $this->belongsTo(ProductVariant::class, 'variant_id'); }
    
    // ✅ ERP STANDARD: Per-line warehouse assignment
    public function warehouse() { return $this->belongsTo(Warehouse::class); }
}
