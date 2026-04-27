<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search');
        $products = Product::where('studentId', 'LIKE', "%$query%")->orWhere('name', 'LIKE', "%$query%")->orWhere('course', 'LIKE', "%$query%")->orWhere('course', 'LIKE', "%$query%")->get()->map(function ($product) {
            $product->qr = QrCode::size(100)->generate(route('products.show', $product->id));

            return $product;
        });
        // $products = Product::all()->map(function ($product) {
        //     $product->qr = QrCode::size(100)->generate(route('products.show', $product->id));

        //     return $product;
        // });

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'studentId' => 'required|unique:products,studentId',
            'name' => 'required',
            'course' => 'required',
            'yearLevel' => 'required|numeric',
        ]);
        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Student Data Created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $qr = QrCode::size(200)->generate(json_encode([
            'studentId' => $product->studentId,
            'name' => $product->name,
            'course' => $product->course,
            'yearLevel' => $product->yearLevel,
        ]));

        return view('products.show', compact('product', 'qr'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'course' => 'required',
            'yearLevel' => 'required|numeric',
        ]);
        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Student Data Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Student Data Deleted');
    }
}
