<?php

namespace App\Traits;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToCompany
{
    /**
     * Get the company that owns the model.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Scope a query to only include records of a given company.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  mixed  $company
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfCompany(Builder $query, $company)
    {
        $companyId = is_object($company) ? $company->id : $company;
        return $query->where('company_id', $companyId);
    }

    /**
     * Set the company_id attribute when creating a new model.
     */
    protected static function bootBelongsToCompany()
    {
        static::creating(function ($model) {
            // If company_id not set and user is authenticated, set from user's company
            if (!$model->company_id && Auth::check() && Auth::user()->company_id) {
                $model->company_id = Auth::user()->company_id;
            }
        });

        // Apply global scope if user is authenticated and has a company
        if (Auth::check() && Auth::user()->company_id && !Auth::user()->is_admin) {
            static::addGlobalScope('company', function (Builder $builder) {
                $builder->where('company_id', Auth::user()->company_id);
            });
        }
    }
}
