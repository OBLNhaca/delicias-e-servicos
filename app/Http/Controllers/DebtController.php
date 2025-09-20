<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Enterprise;
use App\Models\Product;
use App\Models\ProductSale;
use App\Models\Sale;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class DebtController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $debts = Debt::all();

        $i = 0;
        $product_names = [];
        $enterpriseName = [];
        $enterprisePhone = [];
        foreach($debts as $debt) {
            $enterprise = Enterprise::where('id', $debt->enterprise->id)->get()->first();
            $enterpriseName[] = $enterprise->name;
            $enterprisePhone[] = $enterprise->phone;
            $product_sale = ProductSale::where('sale_id', $debt->sale_id)->get()->first();

            $product_names[] = Product::where('id', $product_sale->product_id)->get()->first()->name;
        }
        // dd($debts);

        return view('admin.debts.index', compact('i', 'debts', 'enterpriseName', 'enterprisePhone', 'product_names'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $debt = Debt::where('id', $id)->get()->first();
        $enterprise = Enterprise::where('id', $debt->enterprise->id)->get()->first();
        $enterpriseName = $enterprise->name;
        $enterprisePhone = $enterprise->phone;
        $product_sales = ProductSale::where('sale_id', $debt->sale_id)->get();

        $product_names = [];
        foreach($product_sales as $p_sales) {
            foreach(Product::where('id', $p_sales->product_id)->get() as $product){
                $product_names[] = $product->name;
            }
        }

        return view('admin.debts.show', compact('debt', 'enterpriseName', 'enterprisePhone', 'product_names'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $debt = Debt::where('id', $id)->get()->first();
        $enterprise = Enterprise::where('id', $debt->enterprise_id)->get()->first();
        $enterpriseName = $enterprise->name;
        $enterprisePhone = $enterprise->phone;

        $product_sales = ProductSale::where('sale_id', $debt->sale_id)->get();

        $product_names = [];
        $quantity = 0;
        $description = '';
        $description = Sale::where('id', $debt->sale_id)->get()->first()->description;
        foreach($product_sales as $p_sales) {
            $quantity += $p_sales->quantity_of_pieces;
            foreach(Product::where('id', $p_sales->product_id)->get() as $products){
                $product_names[] = $products->name;
            }
        }
        // dd($product_names);

        return view('admin.debts.edit', compact('debt', 'enterpriseName', 'enterprisePhone', 'product_names', 'quantity', 'description'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try{
            $validate = $request->validate([
                'amount' => 'required'
            ]);

            // dd($request->input('rest'));
            $restValue = $request->input('rest');
            $paingAmount = $request->input('amount');

            $debt = Debt::where('id', $id)->get()->first();
            $debt->value = $restValue >= 0 ? 0 : ($restValue * -1);
            $debt->paid = ($restValue - $paingAmount) >= 0 ? false : true;
            $debt->save();
            return Redirect::to(route('debts.edit', $id));
        } catch (Exception $e){
            return Redirect()->back()->with('error', 'Verifique o valor inserido');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $debt = Debt::findOrFail($id);

        $debt->paid = true;

        $debt->save();

        return Redirect::route('debts.index')->with('success', 'Dívida paga com sucesso');
    }
}
