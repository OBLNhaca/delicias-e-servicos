<?php

namespace App\Http\Controllers;

use App\Models\BrokenProduct;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Stock;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class BrokenProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $broken = BrokenProduct::join('products', 'broken_products.product_id', '=', 'products.id')
            ->select('broken_products.*', 'products.name')->get();
        $i = 0;
        return view('admin.broken-products.index', compact('broken', 'i'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $products = Product::all();
        $user_id = auth()->user()->id;
        return view('admin.broken-products.create', compact('categories', 'products', 'user_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $quantity = 0;
            $validatedData = $request->validate([
                'user_id' => 'required',
                'product_id' => 'required|min:1',
                'quantity' => 'required|min:1',
                'price' => 'required',
                'description' => 'string|nullable'
            ]);

            $product = new BrokenProduct($validatedData);
            $product->save();
            $quantity = $product->quantity;

            // dd($product->product_id);
            $productStock = ProductStock::where('product_id', $product->product_id)->get()->first();
            $productStock->remaining_quantity = $productStock->remaining_quantity - $quantity;
            $productStock->save();

            $lastStock = Stock::orderBy('created_at', 'desc')->limit(1)->get()->first();
            $lastStock->remaining_itens = $lastStock->remaining_itens - $quantity;
            $lastStock->save();

            return Redirect::back()->with('success', 'Quebra registada com sucesso.');
        } catch (Exception $e) {
            // dd($e);
            return Redirect::back()->with('error', 'Ocorreu algum erro verifique os campos.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $brokenProduct = BrokenProduct::findOrFail($id);
        $product = Product::find($brokenProduct->product_id);
        $product_name = $product->name;
        $category = Category::find($product->category_id);

        return view('admin.broken-products.show', compact('product_name', 'brokenProduct', 'category'));
    }

    public function getByCategory($categoryId = null)
    {

        if ($categoryId !== null) {
            $brokenProducts = Product::where('category_id', $categoryId)->get();
            return response()->json($brokenProducts);
        } else {
            return response()->json(['error' => 'Categoria sem produtos']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brokenProduct = BrokenProduct::findOrFail($id);
        $product = Product::find($brokenProduct->product_id);
        $product_name = $product->name;
        $category = Category::find($product->category_id);

        return view('admin.broken-products.edit', compact('product_name', 'brokenProduct', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $brokenProduct = BrokenProduct::find($id);
            $validatedData = $request->validate([
                'price' => 'required',
                'description' => 'required|string'
            ]);

            $price = $validatedData['price'];
            $description = $validatedData['description'];

            $brokenProduct->price = $price;
            $brokenProduct->description = $description;
            $brokenProduct->save();

            return Redirect::route('broken-products.show', $id)->with('success', 'Produto actualizado com sucesso');
        } catch (Exception $e) {
            dd($e);
            return back()->with('error', 'Algum erro ocorreu verifique os campos');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = BrokenProduct::findOrFail($id);

        $product->delete();

        return Redirect::route('broken-products.index')->with('success', 'Produto apagado com sucesso');
    }
}
