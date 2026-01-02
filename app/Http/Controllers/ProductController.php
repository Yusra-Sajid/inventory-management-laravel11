<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier')->get();
        return view('products.index', compact('products'));
    }
    public function create()
    {
        $suppliers = Supplier::all();
        return view('products.create', compact('suppliers'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required|string|max:255',
            'sku' =>'required|string|max:100|unique:products,sku',
            'category' => 'nullable|string|max:255',
            'unit_price'=> 'required|numeric|min:0',
            'current_stock'=>'required|integer|min:0',
            'supplier_id' =>'required|exists:suppliers,id',
        ]);

        product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Product Added Successfully!');
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $suppliers = Supplier::all();
        return view('products.edit', compact('product', 'suppliers'));
    }
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'name' =>'required|string|max:255',
            'sku' =>'required|string|max:100|unique:products,sku,'.$product->id,
            'category' => 'nullable|string|max:255',
            'unit_price'=> 'required|numeric|min:0',
            'current_stock'=> 'required|integer|min:0',
            'supplier_id' => 'required|exists:suppliers,id',

        ]);
        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Product Updated Successfully!');
    }
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success','Product Deleted Successfully!');
    }
}