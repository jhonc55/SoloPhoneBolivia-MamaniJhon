<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'category_id',
    'brand_id',
    'code',
    'name',
    'description',
    'supplier',
    'batch_number',
    'purchase_price',
    'sale_price',
    'stock',
    'minimum_stock',
    'imei',
    'storage',
    'ram',
    'color',
    'warranty_months',
    'image',
    'status'
])]
class Product extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}