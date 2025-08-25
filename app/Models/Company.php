<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'product_limit',
        'tax_id',
        'email',
        'phone',
        'address',
        'active',
        'iban'
    ];

    
    /**
     * Get the users that belong to the company.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the clients that belong to the company.
     */
    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    /**
     * Get the products that belong to the company.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the shipments that belong to the company.
     */
    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    /**
     * Get the suppliers that belong to the company.
     */
    public function suppliers()
    {
        return $this->hasMany(Supplier::class);
    }

    /**
     * Get the invoices that belong to the company.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Check if the company has reached its product limit.
     */
    public function hasReachedProductLimit()
    {
        return $this->products()->count() >= $this->product_limit;
    }

        /**
     * Get the billing address for the client.
     */
    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }
}
