<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    /** @use HasFactory<\Database\Factories\ShipmentFactory> */
    use HasFactory, BelongsToCompany;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'client_id',
        'invoice_id',
        'tracking_number',
        'shipment_date',
        'status',
        'shipped_at',
        'delivered_at',
        // Add any other fields your shipments table has
    ];
    
    /**
     * Get the products in this shipment.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'shipment_product')
            ->withPivot(['quantity'])
            ->withTimestamps();
    }

    /**
     * Get the client that owns the shipment.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the invoice associated with the shipment.
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
