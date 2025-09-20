<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private $months = [
        'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
    ];

    private function getDateFilter($type, $date, $alias = 'created_at')
    {
        if ($type === 'month') {
            return ["EXTRACT(YEAR_MONTH FROM {$alias}) = ?", [str_replace('-', '', substr($date, 0, 7))]];
        } elseif ($type === 'week') {
            $dateObj = Carbon::parse($date);
            $week = $dateObj->weekOfYear;
            return ["WEEK(CAST({$alias} AS DATE), 0) = ?", [$week]];
        } else {
            return ["CAST({$alias} AS DATE) = ?", [$date]];
        }
    }

    public function store(Request $request)
{
    $type = $request->input('type', 'day');
    $date = $request->input('date', Carbon::now()->format('Y-m-d'));

    // Filtrar vendas
    $productSalesFilter = $this->getDateFilter($type, $date, 'ps.created_at');

    // Buscar vendas agregadas por produto
    $product_sales = DB::table('products as p')
        ->join('product_sales as ps', 'p.id', '=', 'ps.product_id')
        ->select(
            'p.id as product_id',
            'p.name',
            'p.price',
            DB::raw('SUM(ps.quantity_of_pieces) as total_quantity'),
            DB::raw('SUM(ps.total_value) as total_value')
        )
        ->whereRaw($productSalesFilter[0], $productSalesFilter[1])
        ->groupBy('p.id', 'p.name', 'p.price')
        ->get();

    $monthly_sales = number_format($product_sales->sum('total_value'), 2, ',', '.');

    // Buscar custo médio ponderado por produto na tabela product_stock
    $costsByProduct = DB::table('product_stock')
        ->select('product_id', DB::raw('
            SUM(quantity * purchase_unitary_price) / SUM(quantity) as average_cost_price
        '))
        ->whereNull('deleted_at')
        ->groupBy('product_id')
        ->pluck('average_cost_price', 'product_id');

    // Calcular custo total dos produtos vendidos
    $total_cost = 0;
    foreach ($product_sales as $ps) {
        $avgCost = isset($costsByProduct[$ps->product_id]) ? $costsByProduct[$ps->product_id] : 0;
        $total_cost += $avgCost * $ps->total_quantity;
    }

    // Filtrar despesas
    $expensesFilter = $this->getDateFilter($type, $date, 'created_at');
    $expenses = Expense::whereRaw($expensesFilter[0], $expensesFilter[1])->get();
    $total_expense_value = number_format($expenses->sum('value'), 2, ',', '.');

    // Filtrar dívidas
    $debtsFilter = $this->getDateFilter($type, $date, 'd.created_at');
    $debts = DB::table('debts as d')
        ->join('enterprises as e', 'd.enterprise_id', '=', 'e.id')
        ->join('users as u', 'u.id', '=', 'd.user_id')
        ->join('sales as s', 's.id', '=', 'd.sale_id')
        ->select('u.name as user_name', 'e.name as enterprise_name', 'd.value', 'd.paid', 's.description')
        ->whereRaw($debtsFilter[0], $debtsFilter[1])
        ->get();

    $total_debts_value = number_format($debts->sum('value'), 2, ',', '.');

    // Filtrar quebras
    $brokenFilter = $this->getDateFilter($type, $date, 'bp.created_at');

    $broken_products = DB::table('broken_products as bp')
        ->join('products as p', 'bp.product_id', '=', 'p.id')
        ->select(
            'p.name',
            'bp.quantity',
            'bp.price',
            DB::raw('bp.quantity * bp.price as total_price')
        )
        ->whereRaw($brokenFilter[0], $brokenFilter[1])
        ->get();

    // Variáveis para PDF e view
    $title = "Relatório de Vendas e Despesas";
    $month = $this->months[Carbon::parse($date)->format('m') - 1];

    // Calcular lucro subtraindo despesas e custo total dos produtos vendidos
    $profit = number_format(
        $product_sales->sum('total_value') - 
        $expenses->sum('value') - 
        $total_cost,
    2, ',', '.');

    // Gerar PDF
    $pdf = Pdf::loadView('admin.report.report', compact(
        'title', 'profit', 'total_expense_value', 'broken_products',
        'expenses', 'product_sales', 'month', 'monthly_sales',
        'debts', 'total_debts_value', 'date'
    ));

    $fileName = "relatorio_{$month}_" . Carbon::parse($date)->format('Y') . "_" . date('d_m_y_H_i_s') . '.pdf';

    return $pdf->stream($fileName, ['Attachment' => 0]);
}

}
