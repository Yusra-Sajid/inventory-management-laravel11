<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width:900px">

    <h4 class="text-center mb-4">Dashboard</h4>

    <div class="mb-3 text-center">
        <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-primary">Suppliers</a>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-success">Products</a>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-sm btn-warning">Purchase Orders</a>
        <a href="{{ route('reports.index') }}" class="btn btn-sm btn-info">Reports</a>
    </div>

    <div class="row g-2 text-center">
        <div class="col-6 col-md-3">
            <div class="border p-2 bg-primary text-white">
                <div>Total Suppliers</div>
                <div class="fs-4">{{ $totalSuppliers }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="border p-2 bg-success text-white">
                <div>Active Products</div>
                <div class="fs-4">{{ $totalActiveProducts }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="border p-2 bg-warning text-dark">
                <div>Low Stock</div>
                <div class="fs-4">{{ $lowStockAlerts }}</div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="border p-2 bg-danger text-white">
                <div>Pending Orders</div>
                <div class="fs-4">{{ $pendingOrders }}</div>
            </div>
        </div>

        <div class="col-12 col-md-3 mt-2">
            <div class="border p-2 bg-info text-white">
                <div>Total Spent This Month</div>
                <div class="fs-5">${{ number_format($totalSpentThisMonth, 2) }}</div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
