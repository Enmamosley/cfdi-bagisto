<?php

namespace Webkul\Facturapi\Repositories;

use Webkul\Core\Eloquent\Repository;

class CustomerTaxInfoRepository extends Repository
{
    /**
     * Specify Model class name.
     */
    public function model(): string
    {
        return \Webkul\Facturapi\Contracts\CustomerTaxInfo::class;
    }

    /**
     * Find tax info by customer ID.
     */
    public function findByCustomerId(int $customerId): mixed
    {
        return $this->findOneByField('customer_id', $customerId);
    }

    /**
     * Find tax info by RFC (tax_id).
     */
    public function findByTaxId(string $taxId): mixed
    {
        return $this->findOneByField('tax_id', strtoupper($taxId));
    }

    /**
     * Create or update tax info for customer.
     */
    public function createOrUpdate(int $customerId, array $data): mixed
    {
        $existing = $this->findByCustomerId($customerId);

        if ($existing) {
            return $this->update($data, $existing->id);
        }

        $data['customer_id'] = $customerId;

        return $this->create($data);
    }
}
