<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('supplier')
            ->search($request->string('q')->trim()->toString())
            ->when($request->boolean('low'), fn ($q) => $q->lowStock())
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('products.index', ['products' => $products]);
    }

    public function create(): View
    {
        return view('products.create', ['product' => new Product(['unit' => 'pcs']), 'suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($request->validated());

        return redirect()->route('products.show', $product)->with('status', __('Product created.'));
    }

    public function show(Product $product): View
    {
        return view('products.show', [
            'product' => $product->load('supplier'),
            'movements' => $product->movements()->paginate(10),
        ]);
    }

    public function edit(Product $product): View
    {
        return view('products.edit', ['product' => $product, 'suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('products.show', $product)->with('status', __('Product updated.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('status', __('Product deleted.'));
    }
}
