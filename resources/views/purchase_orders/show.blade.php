<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width:700px">

    <h4 class="mb-3">Purchase Order #{{ $order->id }}</h4>

    <p><strong>Supplier:</strong> {{ $order->supplier->name ?? '-' }}</p>
    <p><strong>Month/Year:</strong> {{ $order->order_month }}/{{ $order->order_year }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>

    <h5 class="mt-3">Items</h5>

    @if($order->orderItems->count())
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit Cost</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name ?? '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->unit_cost }}</td>
                        <td>{{ $item->quantity * $item->unit_cost }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Total Order Cost:</strong> {{ $order->total_order_cost }}</p>
    @else
        <p>No items found.</p>
    @endif

    <a href="{{ route('purchase-orders.index') }}" class="btn btn-sm btn-secondary mt-2">Back</a>

</div>

</body>
</html>
