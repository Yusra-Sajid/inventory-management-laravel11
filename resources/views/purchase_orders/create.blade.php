<!DOCTYPE html>
<html>
<head>
    <title>Create Purchase Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width:700px">

    <h4 class="mb-3">Create Purchase Order</h4>

    @if($errors->any())
        <div class="alert alert-danger py-2">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('purchase-orders.store') }}">
        @csrf

        <div class="mb-2">
            <select name="supplier_id" class="form-select" required>
                <option value="">Supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-2">
            <input type="number" name="order_month" class="form-control" min="1" max="12" placeholder="Month" required>
        </div>

        <div class="mb-2">
            <input type="number" name="order_year" class="form-control" min="2000" max="2100" placeholder="Year" required>
        </div>

        <div class="mb-3">
            <select name="status" class="form-select" required>
                <option value="Pending" selected>Pending</option>
                <option value="Ordered">Ordered</option>
                <option value="Received">Received</option>
            </select>
        </div>

        <hr>

        <h5>Items</h5>
        <div class="mb-3">
            <select name="items[0][product_id]" class="form-select mb-2" required>
                <option value="">Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>

            <input type="number" name="items[0][quantity]" class="form-control mb-2" placeholder="Quantity" min="1" required>
            <input type="number" step="0.01" name="items[0][unit_cost]" class="form-control mb-2" placeholder="Unit Cost" min="0" required>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-success">Create</button>
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>

    </form>

</div>

</body>
</html>
