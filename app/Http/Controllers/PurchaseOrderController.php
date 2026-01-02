<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Product;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;

class PurchaseOrderController extends Controller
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
                $q->where('name', 'like', "%$search%");
            });
        }

        if ($request->has('export')) {
            $allOrders = $query->get();
            return Excel::download(new OrdersExport($allOrders), 'purchase_orders.xlsx');
        }
        $purchaseOrders = $query->paginate(10)->appends($request->all());

        return view('purchase_orders.index', compact('purchaseOrders', 'suppliers'));
    }
    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        return view('purchase_orders.create', compact('suppliers', 'products'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_month' => 'required|integer|min:1|max:12',
            'order_year'  => 'required|integer|min:2000',
            'status'      => 'required|in:Pending,Ordered,Received',
            'items'       => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_cost'  => 'required|numeric|min:0',
        ]);
        $exists = PurchaseOrder::where('supplier_id', $request->supplier_id)
            ->where('order_month', $request->order_month)
            ->where('order_year', $request->order_year)
            ->first();

        if ($exists) {
            return redirect()->back()->withErrors('This supplier already has a purchase order for this month and year.');
        }

        $order = PurchaseOrder::create($request->only('supplier_id','order_month','order_year','status'));

        foreach ($request->items as $item) {
            $order->orderItems()->create([
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'unit_cost'  => $item['unit_cost'],
            ]);
        }

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order created successfully!');
    }
    public function edit($id)
    {
        $order = PurchaseOrder::with('orderItems')->findOrFail($id);
        $suppliers = Supplier::all();
        $products = Product::all();
        return view('purchase_orders.edit', compact('order', 'suppliers', 'products'));
    }
    public function update(Request $request, $id)
    {
        $order = PurchaseOrder::with('orderItems')->findOrFail($id);

        if ($order->status === 'Received') {
            return redirect()->back()->with('error', 'You cannot update a Received order.');
        }

        $request->validate([
            'supplier_id'        => 'required|exists:suppliers,id',
            'order_month'        => 'required|integer|min:1|max:12',
            'order_year'         => 'required|integer|min:2000|max:2100',
            'status'             => 'required|in:Pending,Ordered,Received',
            'items'              => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_cost'  => 'required|numeric|min:0',
        ]);

        $order->update($request->only('supplier_id','order_month','order_year','status'));
        $order->orderItems()->delete();
        foreach ($request->items as $item) {
            $order->orderItems()->create([
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'unit_cost'  => $item['unit_cost'],
            ]);
        }
        if ($request->status === 'Received') {
            foreach ($order->orderItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->stock_quantity += $item->quantity;
                    $product->save();
                }
            }
        }

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order updated successfully!');
    }
    public function destroy($id)
    {
        $order = PurchaseOrder::findOrFail($id);
        $order->delete();
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order deleted successfully!');
    }
    public function show($id)
    {
        $order = PurchaseOrder::with(['orderItems.product','supplier'])->findOrFail($id);
        return view('purchase_orders.show', compact('order'));
    }
}
