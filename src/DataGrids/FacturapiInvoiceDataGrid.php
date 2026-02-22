<?php

namespace Webkul\Facturapi\DataGrids;

use Illuminate\Support\Facades\DB;
use Webkul\DataGrid\DataGrid;

class FacturapiInvoiceDataGrid extends DataGrid
{
    /**
     * Prepare query builder.
     *
     * @return \Illuminate\Database\Query\Builder
     */
    public function prepareQueryBuilder()
    {
        $queryBuilder = DB::table('facturapi_invoices')
            ->leftJoin('orders', 'facturapi_invoices.order_id', '=', 'orders.id')
            ->leftJoin('customers', 'facturapi_invoices.customer_id', '=', 'customers.id')
            ->leftJoin('customer_tax_info', 'facturapi_invoices.customer_id', '=', 'customer_tax_info.customer_id')
            ->select(
                'facturapi_invoices.id',
                'facturapi_invoices.uuid',
                'facturapi_invoices.series',
                'facturapi_invoices.folio_number',
                'facturapi_invoices.order_id',
                'facturapi_invoices.total',
                'facturapi_invoices.type',
                'facturapi_invoices.status',
                'facturapi_invoices.created_at',
                DB::raw('CONCAT(customers.first_name, " ", customers.last_name) as customer_name'),
                'customer_tax_info.tax_id'
            );

        $this->addFilter('id', 'facturapi_invoices.id');
        $this->addFilter('uuid', 'facturapi_invoices.uuid');
        $this->addFilter('order_id', 'facturapi_invoices.order_id');
        $this->addFilter('status', 'facturapi_invoices.status');
        $this->addFilter('created_at', 'facturapi_invoices.created_at');

        return $queryBuilder;
    }

    /**
     * Prepare columns.
     *
     * @return void
     */
    public function prepareColumns()
    {
        $this->addColumn([
            'index' => 'id',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.id'),
            'type' => 'integer',
            'searchable' => false,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'folio_number',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.folio-number'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
            'closure' => function ($row) {
                return ($row->series ? $row->series.'-' : '').$row->folio_number;
            },
        ]);

        $this->addColumn([
            'index' => 'uuid',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.uuid'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => false,
            'filterable' => true,
            'closure' => function ($row) {
                return $row->uuid ? substr($row->uuid, 0, 8).'...' : '-';
            },
        ]);

        $this->addColumn([
            'index' => 'order_id',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.order-id'),
            'type' => 'integer',
            'searchable' => true,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'customer_name',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.customer'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => true,
            'filterable' => false,
        ]);

        $this->addColumn([
            'index' => 'tax_id',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.tax-id'),
            'type' => 'string',
            'searchable' => true,
            'sortable' => false,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'total',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.total'),
            'type' => 'price',
            'searchable' => false,
            'sortable' => true,
            'filterable' => true,
        ]);

        $this->addColumn([
            'index' => 'type',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.type'),
            'type' => 'string',
            'searchable' => false,
            'sortable' => true,
            'filterable' => true,
            'closure' => function ($row) {
                return trans('facturapi::app.admin.invoices.index.type.'.$row->type);
            },
        ]);

        $this->addColumn([
            'index' => 'status',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.status'),
            'type' => 'string',
            'searchable' => false,
            'sortable' => true,
            'filterable' => true,
            'closure' => function ($row) {
                $statusClasses = [
                    'pending' => 'bg-yellow-100 text-yellow-600',
                    'valid' => 'bg-green-100 text-green-600',
                    'canceled' => 'bg-red-100 text-red-600',
                ];

                $class = $statusClasses[$row->status] ?? 'bg-gray-100 text-gray-600';
                $label = trans('facturapi::app.admin.invoices.index.status.'.$row->status);

                return '<span class="label-style '.$class.'">'.$label.'</span>';
            },
        ]);

        $this->addColumn([
            'index' => 'created_at',
            'label' => trans('facturapi::app.admin.invoices.index.datagrid.created-at'),
            'type' => 'datetime',
            'searchable' => false,
            'sortable' => true,
            'filterable' => true,
        ]);
    }

    /**
     * Prepare actions.
     *
     * @return void
     */
    public function prepareActions()
    {
        $this->addAction([
            'icon' => 'icon-view',
            'title' => trans('admin::app.datagrid.view'),
            'method' => 'GET',
            'url' => function ($row) {
                return route('admin.facturapi.invoices.view', $row->id);
            },
        ]);

        $this->addAction([
            'icon' => 'icon-download',
            'title' => trans('facturapi::app.admin.invoices.view.download-pdf'),
            'method' => 'GET',
            'url' => function ($row) {
                return route('admin.facturapi.invoices.download', [$row->id, 'pdf']);
            },
        ]);
    }
}
