<?php

namespace Webkul\Facturapi\Repositories;

use Webkul\Core\Eloquent\Repository;

class FacturapiInvoiceRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return \Webkul\Facturapi\Contracts\FacturapiInvoice::class;
    }

    /**
     * Find invoice by order ID.
     */
    public function findByOrderId(int $orderId): mixed
    {
        return $this->findOneByField('order_id', $orderId);
    }

    /**
     * Find invoice by Bagisto invoice ID.
     */
    public function findByInvoiceId(int $invoiceId): mixed
    {
        return $this->findOneByField('invoice_id', $invoiceId);
    }

    /**
     * Find invoice by Facturapi ID.
     */
    public function findByFacturapiId(string $facturapiId): mixed
    {
        return $this->findOneByField('facturapi_id', $facturapiId);
    }

    /**
     * Find invoice by UUID.
     */
    public function findByUuid(string $uuid): mixed
    {
        return $this->findOneByField('uuid', $uuid);
    }

    /**
     * Get invoices for a customer.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByCustomerId(int $customerId): mixed
    {
        return $this->findWhere(['customer_id' => $customerId]);
    }

    /**
     * Get the last invoice by series.
     */
    public function getLastBySeries(?string $series): mixed
    {
        return $this->model
            ->where('series', $series)
            ->orderBy('folio_number', 'desc')
            ->first();
    }
}
