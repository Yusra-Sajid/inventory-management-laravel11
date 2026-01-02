<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
</head>
<body>

<div style="max-width:1000px;margin:30px auto;font-family:Arial">

    <h3>Inventory Reports</h3>

    <form method="GET" action="{{ route('reports.index') }}">
        <div>
            <select name="supplier_id">
                <option value="">All Suppliers</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div><br>

        <div>
            <select name="month">
                <option value="">All Months</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                @endfor
            </select>
        </div><br>

        <div>
            <select name="year">
                <option value="">All Years</option>
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div><br>

        <div>
            <select name="status">
                <option value="">All Status</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Ordered" {{ request('status') == 'Ordered' ? 'selected' : '' }}>Ordered</option>
                <option value="Received" {{ request('status') == 'Received' ? 'selected' : '' }}>Received</option>
            </select>
        </div><br>

        <div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product">
        </div><br>

        <button type="submit">Generate</button>
        <button type="submit" name="export" value="1">Export</button>
    </form>

    <br>

    @if($orders->count())
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
            <tr>
                <th>Supplier</th>
                <th>Month</th>
                <th>Year</th>
                <th>Status</th>
                <th>Products</th>
                <th>Total</th>
            </tr>

            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->supplier->name ?? '-' }}</td>
                    <td>{{ $order->order_month }}</td>
                    <td>{{ $order->order_year }}</td>
                    <td>{{ $order->status }}</td>
                    <td>
                        @foreach($order->orderItems as $item)
                            {{ $item->product->name ?? '-' }}
                            ({{ $item->quantity }} x {{ $item->unit_cost }})<br>
                        @endforeach
                    </td>
                    <td>{{ $order->total_order_cost }}</td>
                </tr>
            @endforeach
        </table>

        <br>
        {{ $orders->links() }}
    @else
        <p>No orders found</p>
    @endif

</div>

</body>
</html>
