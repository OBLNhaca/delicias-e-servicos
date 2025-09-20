<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::with('product')->get();
        return view('admin.warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.warehouses.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        Warehouse::create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'note' => $request->note,
            'confirmed' => $request->confirmed
        ]);

        return redirect()->route('warehouses.index')->with('success', 'Produto registado no armazém. Aguardando confirmação.');
    }

    // Método show: mostra detalhes de uma entrada do armazém
    public function show($id)
    {
        $adjustment = Warehouse::with('product')->findOrFail($id);
        return view('admin.warehouses.show', compact('adjustment'));
    }

    // Método edit: exibe formulário para editar a entrada do armazém
    public function edit($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $products = Product::all();
        return view('admin.warehouses.edit', compact('warehouse', 'products'));
    }

    // Método update: para salvar alterações do edit (opcional, mas geralmente necessário)
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
            'confirmed' => 'boolean',
        ]);

        $warehouse = Warehouse::findOrFail($id);
        $warehouse->update([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'note' => $request->note,
            'confirmed' => $request->confirmed ?? false,
        ]);

        return redirect()->route('warehouses.index')->with('success', 'Entrada do armazém atualizada com sucesso.');
    }

    public function confirm($id)
    {
        $item = Warehouse::findOrFail($id);
        $item->confirmed = true;
        $item->save();

        return back()->with('success', 'Produto confirmado no armazém.');
    }

    public function destroy($id)
    {
        $item = Warehouse::findOrFail($id);
        $item->delete();

        return back()->with('success', 'Entrada removida.');
    }
}
