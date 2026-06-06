<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [];

        for ($i = 1; $i <= 20; $i++) {
            $products[] = [
                'id' => $i,
                'name' => 'Product ' . $i,
                'description' => 'Description product ' . $i,
                'price' => rand(10000, 50000)
            ];
        }

        return view('products.list', compact('products'));
    }

    public function create()
    {
        return view('products.form');
    }

    public function store(Request $request)
    {
        return redirect()->route('products');
    }

    public function edit($id)
    {
        $product = [
            'id' => $id,
            'name' => 'Product ' . $id,
            'description' => 'Description product ' . $id,
            'price' => 20000
        ];

        return view('products.form', compact('product'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('products');
    }

    public function show($id)
    {
        $product = [
            'id' => $id,
            'name' => 'Product ' . $id,
            'description' => 'Description product ' . $id,
            'price' => 20000
        ];

        return view('products.show', compact('product'));
    }
}
