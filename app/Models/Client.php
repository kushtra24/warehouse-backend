<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    /** @use HasFactory<\Database\Factories\ClientFactory> */
    use HasFactory, BelongsToCompany;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'type',
        'companyName',
        'firstName',
        'lastName',
        'taxId',
        'iban',
        'email',
        'phone',
        'address_id',
        'billing_address_id',
        'notes',
    ];
    
    /**
     * Get the main address for the client.
     */
    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    /**
     * Get all addresses for the client.
     */
    public function addresses()
    {
        // This assumes addresses belong to the same company as the client
        return Address::where('company_id', $this->company_id);
    }

    /**
     * Get the shipping address for the client.
     */
    public function shippingAddress()
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    /**
     * Get the billing address for the client.
     */
    public function billingAddress()
    {
        return $this->belongsTo(Address::class, 'billing_address_id');
    }
    
}
