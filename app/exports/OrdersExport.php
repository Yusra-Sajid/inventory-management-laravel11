<?php

namespace App\Exports;

use App\Models\PurchaseOrder;

class OrdersExport
{
    protected $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }
    public function export()
    {
        $data = [];
        $data[] = ['Supplier', 'Month', 'Year', 'Status', 'Total Cost', 'Products'];

        foreach ($this->orders as $order) {
            $products = $order->orderItems->map(function ($item) {
                return $item->product->name . ' x ' . $item->quantity;
            })->implode(', ');

            $data[] = [
                $order->supplier->name,
                $order->order_month,
                $order->order_year,
                $order->status,
                $order->total_order_cost,
                $products,
            ];
        }

        return $data;
    }
    public function download($filename = 'orders_report.xlsx')
    {
        $data = $this->export();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $output = fopen('php://output', 'w');

        foreach ($data as $row) {
            fputcsv($output, $row, "\t");
        }

        fclose($output);
        exit;
    }
}
