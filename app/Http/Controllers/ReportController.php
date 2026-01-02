<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Exports\OrdersExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $suppliers = Supplier::all();
        $query = PurchaseOrder::with(['orderItems.product', 'supplier']);
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }
        if ($request->filled('month')) {
            $query->where('order_month', $request->month);
        }
        if ($request->filled('year')) {
            $query->where('order_year', $request->year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('orderItems.product', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }
        if ($request->has('export')) {
            $ordersForExport = $query->get();
            $export = new OrdersExport($ordersForExport);
            return $export->download('orders_report.xlsx');
        }
        $orders = $query->paginate(10)->appends($request->all());
        return view('reports.index', compact('suppliers', 'orders'));
    }
}
