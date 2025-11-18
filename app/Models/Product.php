<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_id', 'name', 'cat', 'qty', 'price', 'picture_id'
    ];

    // Auto-generate product_id like PROOD001, PROOD002...
    protected static function booted()
    {
        static::creating(function ($product) {

            // If product_id is not manually provided
            if (empty($product->product_id)) {

                // Get last record ordered by product_id
                $lastProduct = self::orderBy('product_id', 'desc')->first();

                if ($lastProduct) {
                    // Extract last 3 digits from product_id
                    $lastNumber = (int) substr($lastProduct->product_id, -3);
                    $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    // First product starts at 001
                    $newNumber = '001';
                }

                // Final format: PROOD + 3-digit number
                $product->product_id = 'PROOD' . $newNumber;
            }
        });
    }
}
