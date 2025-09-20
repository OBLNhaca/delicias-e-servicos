<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $i = 0;
        $products = Product::all();
        if (request()->ajax()) {
            return response()->json($products);
        }

        return view('admin.products.index', compact('products', 'i'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $categories = Category::all();
        // dd("Aqui");
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'category_id' => 'required',
                'name' => 'required|string|max:200',
                'type' => 'required',
                'reference' => 'string|nullable',
                'barcode' => 'string|nullable|unique:products,barcode',
                'price' => 'nullable',
                'description' => 'string|nullable',
            ]);
            $product = Product::create($validatedData);

            if (request()->ajax()) {
                return response()->json($product, 201);
            }

            return Redirect::route('products.create')->with('success', 'Produto registado com sucesso');
        } catch (Exception $e) {
            return Redirect::back()->with('error', 'Ocorreu algum erro verifique os campos.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        $category = Category::find($product->category_id);

        return view('admin.products.show', compact('product', 'category'));
    }

    public function price($productId)
    {
        $price = Product::select('price')->where('id', $productId)->first();
        return response()->json($price);
    }

    public function showSelecedProduct(string $id)
    {
        $product = Product::find($id);
        if ($product) {
            return response()->json($product);
        } else {
            return response()->json(['error' => 'Produto não encontrado'], 404);
        }
    }

    public function checkDiscount(string $id)
    {
        $productStock = ProductStock::where('product_id', $id)->orderBy('created_at', 'desc')->limit(1)->get()->first();
        $productName = Product::where('id', $id)->get()->first()->name;
        if ($productStock) {
            return response()->json([$productStock, $productName]);
        } else {
            return response()->json(['error' => 'Produto não encontrado'], 404);
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $category = Category::find($product->category_id);

        return view('admin.products.edit', compact('product', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        $inputs = $request->all();

        $validatedDate = $request->validate([
            'name' => 'required|string|max:200',
            'reference' => 'string|nullable',
            'price' => 'required',
            'description' => 'string|nullable'
        ]);

        try {

            DB::beginTransaction();
            $product->name = $request->input('name');
            $product->reference = $request->input('reference');
            $product->price = $request->input('price');
            $product->description = $request->input('description');
            $product->save();
            DB::commit();

            return Redirect::route('products.index')->with('success', 'Produto registado com sucesso');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('erro', 'Algum erro ocorreu');
        }
    }

    public function findByBarcode($barcode)
    {
        $product = Product::where('barcode', $barcode)->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    public function imprimirRecibo()
    {
        try {
            $connector = new WindowsPrintConnector("XP58"); // Nome exato da impressora
            $printer = new Printer($connector);

            // Cabeçalho
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->text("***** DELÍCIAS E SERVIÇOS *****\n");
            $printer->text("RECIBO DE VENDA\n");
            $printer->setEmphasis(false);
            $printer->text("----------------------------\n");

            // Lista de produtos (exemplo dinâmico)
            $produtos = [
                ['nome' => 'Camisa', 'qtd' => 2, 'preco' => 25.00],
                ['nome' => 'Calca', 'qtd' => 1, 'preco' => 60.00]
            ];

            $total = 0;
            foreach ($produtos as $p) {
                $subtotal = $p['qtd'] * $p['preco'];
                $total += $subtotal;
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->text(str_pad($p['nome'], 10) . " x" . $p['qtd'] . "  R$ " . number_format($subtotal, 2) . "\n");
            }

            $printer->text("----------------------------\n");

            // Total
            $printer->setEmphasis(true);
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            $printer->text("TOTAL: MZN " . number_format($total, 2) . "\n");
            $printer->setEmphasis(false);

            // Rodapé
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("----------------------------\n");
            $printer->text("Data: " . date('d/m/Y H:i') . "\n");
            $printer->text("Obrigado pela preferencia!\n");
            $printer->text("\n\n");

            // Corte e avanço extra para garantir que o papel não fique preso
            $printer->cut(Printer::CUT_FULL, 3);

            $printer->close();

            return "Recibo impresso com sucesso!";
        } catch (\Exception $e) {
            return "Erro ao imprimir: " . $e->getMessage();
        }
    }

    public function search(Request $request)
{
    $query = $request->get('q');
    
    $products = Product::where('name', 'LIKE', '%' . $query . '%')
                      ->orWhere('description', 'LIKE', '%' . $query . '%')
                      ->limit(10)
                      ->get(['id', 'name', 'price', 'barcode']);
    
    return response()->json($products);
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return Redirect::route('products.index')->with('success', 'Produto apagado com sucesso');
    }
}
