<!DOCTYPE html>
<html>
<head>
    <title>Edit Purchase Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width:700px">

    <h4 class="mb-3">Edit Purchase Order</h4>

    @if($errors->any())
        <div class="alert alert-danger py-2">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('purchase-orders.update', $order->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-2">
            <select name="supplier_id" class="form-select" required>
                <option value="">Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ $order->supplier_id == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-2">
            <input type="number" name="order_month" class="form-control" value="{{ $order->order_month }}" min="1" max="12" required placeholder="Month">
        </div>

        <div class="mb-3">
            <input type="number" name="order_year" class="form-control" value="{{ $order->order_year }}" min="2000" max="2100" required placeholder="Year">
        </div>

        <div class="mb-3">
            <select name="status" class="form-select" required>
                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Ordered" {{ $order->status == 'Ordered' ? 'selected' : '' }}>Ordered</option>
                <option value="Received" {{ $order->status == 'Received' ? 'selected' : '' }}>Received</option>
            </select>
        </div>

        <hr>

        @foreach($order->orderItems as $i => $item)
            <div class="border p-2 mb-3">

                <div class="mb-2">
                    <select name="items[{{ $i }}][product_id]" class="form-select" required>
                        <option value="">Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-2">
                    <input type="number" name="items[{{ $i }}][quantity]" class="form-control" value="{{ $item->quantity }}" min="1" required placeholder="Quantity">
                </div>

                <div>
                    <input type="number" step="0.01" name="items[{{ $i }}][unit_cost]" class="form-control" value="{{ $item->unit_cost }}" min="0" required placeholder="Unit Cost">
                </div>

            </div>
        @endforeach

        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-success">Update</button>
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>

    </form>
</div>

</body>
</html>
