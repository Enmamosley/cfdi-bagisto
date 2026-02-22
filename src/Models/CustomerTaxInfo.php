<?php

namespace Webkul\Facturapi\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Facturapi\Contracts\CustomerTaxInfo as CustomerTaxInfoContract;
use Webkul\Facturapi\Database\Factories\CustomerTaxInfoFactory;

class CustomerTaxInfo extends Model implements CustomerTaxInfoContract
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customer_tax_info';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'customer_id',
        'tax_id',
        'legal_name',
        'tax_system',
        'cfdi_use',
        'zip',
        'facturapi_customer_id',
        'is_validated',
        'validated_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_validated' => 'boolean',
            'validated_at' => 'datetime',
        ];
    }

    /**
     * Get the customer that owns the tax info.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Customer\Models\Customer::class);
    }

    /**
     * Determine if RFC is from a company (Persona Moral).
     */
    public function isCompany(): bool
    {
        return strlen($this->tax_id) === 12;
    }

    /**
     * Determine if RFC is from an individual (Persona Física).
     */
    public function isIndividual(): bool
    {
        return strlen($this->tax_id) === 13;
    }

    /**
     * Get the formatted tax system label.
     */
    public function getTaxSystemLabelAttribute(): string
    {
        return trans('facturapi::app.enums.tax-system.'.$this->tax_system);
    }

    /**
     * Get the formatted CFDI use label.
     */
    public function getCfdiUseLabelAttribute(): string
    {
        return trans('facturapi::app.enums.cfdi-use.'.$this->cfdi_use);
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): CustomerTaxInfoFactory
    {
        return CustomerTaxInfoFactory::new();
    }
}
