<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory, BelongsToCompany;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'street',
        'city',
        'state',
        'zip',
        'country',
        'postalCode'
    ];

    /**
     * Get the clients that use this address as their main address.
     */
    public function clients()
    {
        return $this->hasMany(Client::class, 'address_id');
    }

    /**
     * Get the client that owns the address.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the clients that use this address as their billing address.
     */
    public function billingClients()
    {
        return $this->hasMany(Client::class, 'billing_address_id');
    }
}
