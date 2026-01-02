<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return view('suppliers.index', [
            'suppliers' => Supplier::all()
        ]);
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:suppliers,email',
            'phone' => 'nullable|max:20',
            'address' => 'nullable|max:255',
            'company_name' => 'required|max:255',
            'status' => 'required|in:Active,On Hold,Blacklisted',
        ]);

        Supplier::create($data);

        return redirect()->route('suppliers.index')->with('success', 'Supplier Added Successfully!');
    }

    public function edit($id)
    {
        return view('suppliers.edit', [
            'supplier' => Supplier::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'nullable|max:20',
            'address' => 'nullable|max:255',
            'company_name' => 'required|max:255',
            'status' => 'required|in:Active,On Hold,Blacklisted',
        ]);

        $supplier->update($data);

        return redirect()->route('suppliers.index')->with('success', 'Supplier Updated Successfully!');
    }

    public function destroy($id)
    {
        Supplier::findOrFail($id)->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier Deleted Successfully!');
    }
}
