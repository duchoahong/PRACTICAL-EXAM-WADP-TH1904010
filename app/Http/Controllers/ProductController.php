<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'ProductType' => ['required', 'max:3', 'regex:/^[A-Za-z0-9]+$/'],
            'ProductCode' => ['required', 'max:6', 'regex:/^[A-Za-z0-9]+$/'],
            'ProductName' => ['nullable', 'max:50'],
            'Quantity'    => ['nullable', 'numeric', 'min:0'],
            'Note'        => ['nullable', 'max:60'],
        ];
    }

    private function messages(): array
    {
        return [
            'ProductType.required' => 'Product type is required.',
            'ProductType.max'      => 'Product type must be at most 3 characters.',
            'ProductType.regex'    => 'Product type must not contain special characters (letters and digits only).',
            'ProductCode.required' => 'Product code is required.',
            'ProductCode.max'      => 'Product code must be at most 6 characters.',
            'ProductCode.regex'    => 'Product code must not contain special characters (letters and digits only).',
            'ProductName.max'      => 'Product name must be at most 50 characters.',
            'Quantity.numeric'     => 'Quantity must be a number.',
            'Quantity.min'         => 'Quantity must not be negative.',
            'Note.max'             => 'Note must be at most 60 characters.',
        ];
    }

    public function index()
    {
        $products = Product::orderBy('Id', 'desc')->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['Quantity'] = $data['Quantity'] ?? 0;

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product added.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate($this->rules(), $this->messages());
        $data['Quantity'] = $data['Quantity'] ?? 0;

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function report()
    {
        $rows = Product::select('ProductType', DB::raw('SUM(Quantity) as TotalQuantity'))
            ->groupBy('ProductType')
            ->orderBy('ProductType')
            ->get();

        return view('products.report', compact('rows'));
    }
}
