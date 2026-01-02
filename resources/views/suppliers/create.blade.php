<!DOCTYPE html>
<html>
<head>
    <title>Add Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width:600px">
    <h4 class="mb-3">Add Supplier</h4>

    @if($errors->any())
        <div class="alert alert-danger py-2">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('suppliers.store') }}">
        @csrf

        <div class="mb-2">
            <input name="name" class="form-control" placeholder="Name" required>
        </div>

        <div class="mb-2">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-2">
            <input name="phone" class="form-control" placeholder="Phone">
        </div>

        <div class="mb-2">
            <input name="address" class="form-control" placeholder="Address">
        </div>

        <div class="mb-2">
            <input name="company_name" class="form-control" placeholder="Company Name" required>
        </div>

        <div class="mb-3">
            <select name="status" class="form-select" required>
                <option value="Active">Active</option>
                <option value="On Hold">On Hold</option>
                <option value="Blacklisted">Blacklisted</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-success">Save</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-secondary">Back</a>
        </div>
    </form>
</div>

</body>
</html>
