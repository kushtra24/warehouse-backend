<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory, BelongsToCompany;

    protected $fillable = [
        'company_id',
        'name',
        'description',
        'price',
        'unit_price',
        'barcode',
        'sku',
        'stock',
        'type',
        'category',
        'supplier_id',
        'expirationDate',
        'location',
        'minStockLevel',
        'unit',
        'initialStock',
        'size'
    ];

    public function invoices()
    {
        return $this->belongsToMany(Invoice::class, 'invoice_product')
            ->withPivot(['description', 'quantity', 'unit_price', 'total'])
            ->withTimestamps();
    }

    public function shipments()
    {
        return $this->belongsToMany(Shipment::class, 'shipment_product')
            ->withPivot(['quantity', 'notes'])
            ->withTimestamps();
    }
}
