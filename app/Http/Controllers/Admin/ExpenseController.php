<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!empty($_GET['month']) && !empty($_GET['year'])) {
            $month = $_GET['month'];
            $year = $_GET['year'];

            $expenses = Expense::whereYear('payment_date', $year)
                ->whereMonth('payment_date', $month)
                ->get();
        } else {
            $expenses = Expense::all();
        }
        return view('admin.expenses.index', compact('expenses'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.expenses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $expenseData = $request->validate([
            'expense_type' => 'required|string',
            'value' => 'required',
            'payment_date' => 'required',
            'description' => 'string|nullable'
        ]);

        $stock = Stock::where('finished', '=', 0)->get()->first();

        if ($request->value > $stock->obtained_value)
            return Redirect::back()->with('error', 'Valor da despesa demasiada elevada');

        $newObtainedValue = $stock->obtained_value - $request->value;


        $stock->obtained_value = $newObtainedValue;
        $stock->save();

        $expense = Expense::create($expenseData);

        return Redirect::route('expenses.index')->with('success', 'Despesa de ' . $request->expense_type . ' paga com sucesso');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        //
    }
}
