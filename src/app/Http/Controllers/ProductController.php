<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->sort === 'high') {
        $query->orderBy('price', 'desc');
        } elseif ($request->sort === 'low') {
            $query->orderBy('price', 'asc');
        }
        $products = $query->paginate(6);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.register');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'image' => 'nullable|image',
        'size' => 'required|string',
        'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
        $validated['image_path'] = $path;
        }

        Product::create($validated);

        return redirect()->route('products.index')->with('success', '商品を登録しました');
    }

    public function update(UpdateRequest $request, Product $product)
    {
        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->season = $request->season;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image_path = $path;
        }
        $product->save();

        return redirect()->route('products.index')->with('success', '商品情報を更新しました');

    }

    public function search(Request $request)
    {
        $query = Product::query();

        if ($request->filled('keyword')) {
        $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->sort === 'high') {
        $query->orderBy('price', 'desc');
        } elseif ($request->sort === 'low') {
        $query->orderBy('price', 'asc');
        }

        $products = $query->paginate(6);

        return view('products.search', compact('products'));

    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

}
