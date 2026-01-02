<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSuppliers = Supplier::count();
        $totalActiveProducts = Product::where('stock_quantity', '>', 0)->count();

        $lowStockAlerts = Product::where('stock_quantity', '<', 10)->count();
        $pendingOrders = PurchaseOrder::where('status', 'Pending')->count();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $totalSpentThisMonth = PurchaseOrder::with('orderItems')
            ->where('status', 'Received')
            ->where('order_month', $currentMonth)
            ->where('order_year', $currentYear)
            ->get()
            ->sum(function($order){
                return $order->orderItems->sum(function($item){
                    return $item->quantity * $item->unit_cost;
                });
            });

        return view('dashboard.dashboard', compact(
            'totalSuppliers',
            'totalActiveProducts',
            'lowStockAlerts',
            'pendingOrders',
            'totalSpentThisMonth'
        ));
    }
}
