<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stocks = Stock::all();


        return view('admin.stocks.index', compact('stocks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('admin.stocks.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // app/Http/Controllers/StockController.php

    public function store(Request $request)
    {
        $request->validate([
            'aquisition_date' => 'required|date',
            // 'aquisition_value' => 'required|numeric',
            'description' => 'nullable|string',
            'selected_products' => 'required|string',
        ]);
        // dd($request->input("selected_products"));
        // Iniciar a transação
        DB::beginTransaction();

        try {
            //Buscar o estoque anterior
            $lastStock = Stock::orderBy('created_at', 'desc')->limit(1)->get()->first();

            // Criar o estoque principal
            $stock = new Stock();
            $stock->aquisition_date = $request->aquisition_date;
            $stock->quantity_of_itens = 0;
            $stock->min_itens = 0;
            $stock->remaining_itens = 0;
            $stock->aquisition_value = 0;
            $stock->estimated_profit = 0;
            $stock->description = $request->description;
            $stock->save();

            $selectedProducts = json_decode($request->selected_products, true);

            $totalOfItens = 0;
            $aquisitionValue = 0;
            $totalObtained = 0;
            if (!empty($selectedProducts)) {
                foreach ($selectedProducts as $productData) {
                    $productId = $productData['product_id'];
                    $quantity = $productData['quantity'];
                    $maximium_discount = $productData['maximium_discount'];
                    $unityOfMeasurement = $productData['unity_of_measurement'];
                    $purchaseUnitaryPrice = $productData['purchase_unitary_price'];
                    $saleUnitaryPrice = $productData['sale_unitary_price'];
                    $expireDate = $productData['expire_date'];

                    $stock->products()->attach($productId, [
                        'quantity' => $quantity,
                        'unity_of_measuring' => $unityOfMeasurement,
                        'remaining_quantity' => $quantity,
                        'purchase_unitary_price' => $purchaseUnitaryPrice,
                        'sale_unitary_price' => $saleUnitaryPrice,
                        'maximium_discount' => $maximium_discount || 0,
                        'expire_date' => $expireDate
                    ]);

                    $product = Product::find($productId);
                    if ($product) {
                        $product->update([
                            'price' => $saleUnitaryPrice,
                        ]);
                    }

                    $totalOfItens += $quantity;
                    $aquisitionValue += $purchaseUnitaryPrice * $quantity;
                    $totalObtained += $saleUnitaryPrice * $quantity;
                }
            }
            $estimatedProfit = $totalObtained - $aquisitionValue;
            $minItens = $totalOfItens * 0.25;

            //Recalcular os valores junto com o stock antigo
            $lastRemainingQuantity = 0;
            $lastAquisitionValue = 0;
            $lastTotalObtained = 0;
            $obtainedValue = 0;

            //Buscar os produtos do estoque anterior
            if($lastStock){
                $productStocks = ProductStock::where('stock_id', $lastStock->id)->get();
                $newProductStocks = ProductStock::where('stock_id', $stock->id)->get();
                foreach($productStocks as $productStock) {
                    if($productStock->remaining_quantity > 0){
                        $findPs = ProductStock::where('stock_id', $stock->id)
                                                ->where('product_id', $productStock->product_id)->get()->first();
                        if($findPs) {
                            $findPs->quantity += $productStock->remaining_quantity;
                            $findPs->remaining_quantity += $productStock->remaining_quantity;
                            $findPs->save();
                        } else {
                            $productStock->stock_id = $stock->id;
                        }
                    }
                    // dd($productStock);
                    $productStock->save();

                    $lastRemainingQuantity += $productStock->remaining_quantity;
                    $lastAquisitionValue += $productStock->remaining_quantity * $productStock->purchase_unitary_price;
                    $lastTotalObtained += $productStock->saleUnitPrice * $productStock->remaining_quantity;
                }

                //Recalcular os valores finais
                $totalOfItens += $lastStock->remaining_itens;
                $minItens = $totalOfItens * 0.25;
                $aquisitionValue += $lastAquisitionValue;
                $totalObtained += $lastTotalObtained;
                $estimatedProfit += $totalObtained - $aquisitionValue;

                //Actualizar os dados do stock anterior
                $lastStock->finished = true;
                $lastStock->remaining_itens -= $lastStock->remaining_itens;
                $lastStock->quantity_of_itens -= $lastStock->remaining_itens;
                $lastStock->remaining_itens -= $lastStock->remaining_itens;
                $lastStock->save();

                $obtainedValue = $lastStock->obtained_value;
            }

            //Salvar o novo stock
            $stock->quantity_of_itens = $totalOfItens;
            $stock->remaining_itens = $totalOfItens;
            $stock->min_itens = $minItens;
            $stock->aquisition_value = $aquisitionValue;
            $stock->estimated_profit = $estimatedProfit;
            $stock->obtained_value = $obtainedValue;
            $stock->save();

            // Confirmar a transação
            DB::commit();

            return redirect()->route('stocks.index')->with('success', 'Estoque registrado com sucesso!');
        } catch (\Exception $e) {
            // Reverter a transação em caso de erro
            DB::rollBack();
            // dd($e);
            return redirect()->back()->with('error', 'Ocorreu um erro ao registrar o estoque: ' . $e->getMessage());
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Stock $stock)
    {
        $i = 0;
        $productStocks = ProductStock::all();
        $products = [];

        foreach ($productStocks as $productStock) {
            if ($productStock->stock_id == $stock->id) {
                $products[$i] = array_merge($stock->products[$i]->toArray(), $productStock->toArray());
                $i++;
            }
        }

        return view('admin.stocks.show', compact('stock', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stock $stock)
    {

        $i = 0;
        $productStocks = ProductStock::all();
        $products = [];

        foreach ($productStocks as $productStock) {
            if ($productStock->stock_id == $stock->id) {
                $products[$i] = array_merge($stock->products[$i]->toArray(), $productStock->toArray());
                $i++;
            }
        }

        return view('admin.stocks.edit', compact('stock','products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stock $stock)
    {
        //
    }

    public function ajustProductsForm(string $stock_id, string $product_id)
    {
        $productStock = ProductStock::select('*')
            ->where('stock_id', '=', $stock_id)
            ->where('product_id', '=', $product_id)
            ->get()[0];

        return view('admin.stocks.ajust_product', compact('productStock'));
    }

    public function ajustProducts(Request $request, string $id)
    {
        $productStock = ProductStock::find($id);
        $stock = Stock::find($productStock->stock_id);

        $request->validate([
            'additional_quantity' => 'required|integer',
            'purchase_unitary_price' => 'required',
            'sale_unitary_price' => 'required',
            'maximium_discount' => 'required',
            'description' => 'nullable'
        ]);

        $quantityOfProducts = $productStock->quantity + $request->additional_quantity;
        $remainingQuantity = $productStock->remaining_quantity + $request->additional_quantity;
        $quantityOfItens = $stock->quantity_of_itens + $request->additional_quantity;
        $remainingItens = $stock->remaining_itens + $request->additional_quantity;
        $minItens = ($stock->quantity_of_itens + $request->additional_quantity) * 0.25;

        $productStock->update([
            'quantity' => $quantityOfProducts,
            'remaining_quantity' => $remainingQuantity,
            'purchase_unitary_price' => $request->purchase_unitary_price,
            'sale_unitary_price' => $request->sale_unitary_price,
            'maximium_discount' => $request->maximium_discount,
            '' => $request->ajust_rasion
        ]);

        $stock->update([
            'quantity_of_itens' => $quantityOfItens,
            'remaining_itens' => $remainingItens,
            'min_itens' => $minItens
        ]);

        return Redirect::route('stocks.index')->with('success', 'Stock Ajustado Com Sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stock = Stock::find($id);

        $stock->delete();

        return Redirect::route('stocks.index')->with('success', 'Stock bloqueiado com sucesso');
    }
}
