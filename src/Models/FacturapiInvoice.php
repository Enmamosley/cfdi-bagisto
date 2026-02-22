<?php

namespace Webkul\Facturapi\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Facturapi\Contracts\FacturapiInvoice as FacturapiInvoiceContract;
use Webkul\Facturapi\Database\Factories\FacturapiInvoiceFactory;
use Webkul\Facturapi\Enums\InvoiceStatus;
use Webkul\Facturapi\Enums\InvoiceType;

class FacturapiInvoice extends Model implements FacturapiInvoiceContract
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'facturapi_invoices';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'order_id',
        'invoice_id',
        'customer_id',
        'facturapi_id',
        'uuid',
        'series',
        'folio_number',
        'type',
        'status',
        'total',
        'cfdi_use',
        'payment_form',
        'payment_method',
        'pdf_url',
        'xml_url',
        'cancellation_status',
        'canceled_at',
        'raw_response',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'raw_response' => 'array',
            'canceled_at' => 'datetime',
            'total' => 'decimal:2',
            'type' => InvoiceType::class,
            'status' => InvoiceStatus::class,
        ];
    }

    /**
     * Get the order that owns the invoice.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Sales\Models\Order::class);
    }

    /**
     * Get the Bagisto invoice (internal).
     */
    public function bagistoInvoice(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Sales\Models\Invoice::class, 'invoice_id');
    }

    /**
     * Get the customer that owns the invoice.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(\Webkul\Customer\Models\Customer::class);
    }

    /**
     * Get the full folio (series + number).
     */
    public function getFullFolioAttribute(): string
    {
        return ($this->series ? $this->series.'-' : '').$this->folio_number;
    }

    /**
     * Check if invoice can be canceled.
     */
    public function canBeCanceled(): bool
    {
        return $this->status === InvoiceStatus::Valid;
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): FacturapiInvoiceFactory
    {
        return FacturapiInvoiceFactory::new();
    }
}
