<!DOCTYPE html>
<html>
<head>
    <title>Purchase Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width:1000px">

    <h4 class="mb-3">Purchase Orders</h4>

    @if(session('success'))
        <div class="alert alert-success py-1">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger py-1">{{ session('error') }}</div>
    @endif

    <a href="{{ route('purchase-orders.create') }}" class="btn btn-sm btn-primary mb-3">Add Purchase Order</a>

    @if($purchaseOrders->count())
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Supplier</th>
                    <th>Month</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>Products</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchaseOrders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->supplier->name ?? '-' }}</td>
                        <td>{{ $order->order_month }}</td>
                        <td>{{ $order->order_year }}</td>
                        <td>{{ $order->status }}</td>
                        <td>
                            @foreach($order->orderItems as $item)
                                {{ $item->product->name ?? '-' }} ({{ $item->quantity }} x {{ $item->unit_cost }})<br>
                            @endforeach
                        </td>
                        <td>{{ $order->total_order_cost }}</td>
                        <td>
                            <a href="{{ route('purchase-orders.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('purchase-orders.edit', $order->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('purchase-orders.destroy', $order->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $purchaseOrders->links() }}
    @else
        <p class="text-center mt-2">No purchase orders found.</p>
    @endif

</div>

</body>
</html>
