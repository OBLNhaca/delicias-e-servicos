<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Debt;
use App\Models\Expense;
use App\Models\Notification;
use App\Models\Product;
use App\Models\ProductSale;
use App\Models\Sale;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        // Base queries
        $salesQuery = Sale::query();
        $productSalesQuery = ProductSale::query();
        $debtsQuery = Debt::query();
        $expenseQuery = Expense::query();
        $notificationQuery = Notification::query();

        if (!$isAdmin) {
            $salesQuery->where('user_id', $user->id);
            $productSalesQuery->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                              ->where('sales.user_id', $user->id);
            $debtsQuery->where('user_id', $user->id);

            if (Schema::hasColumn('expenses', 'user_id')) {
                $expenseQuery->where('user_id', $user->id);
            }

            $notificationQuery->where('user_id', $user->id);
        }

        $stock = Stock::where('finished', '=', 0)->first();
        $totalOfSales = $productSalesQuery->sum('total_value');
        $debts = $debtsQuery->whereRaw('MONTH(NOW()) = EXTRACT(MONTH FROM created_at)')->count();
        $sales = $salesQuery->count();
        $products = Product::count();
        $expenseValue = $expenseQuery->sum('value');
        $notifications = $notificationQuery->where('state', 'unread')->get();

        $dailySales = (clone $productSalesQuery)->whereDate('product_sales.created_at', Carbon::today())->sum('total_value');
        $dailySalesCount = (clone $salesQuery)->whereDate('created_at', Carbon::today())->count();

        // ✅ Corrigido: nova query limpa para evitar join duplicado
        $recentSales = ProductSale::select('product_sales.*', 'sales.user_id', 'products.name as product_name')
            ->join('sales', 'product_sales.sale_id', '=', 'sales.id')
            ->join('products', 'product_sales.product_id', '=', 'products.id')
            ->when(!$isAdmin, function ($query) use ($user) {
                $query->where('sales.user_id', $user->id);
            })
            ->whereDate('product_sales.created_at', Carbon::today())
            ->orderBy('product_sales.created_at', 'desc')
            ->limit(5)
            ->get();

        $chartData = $this->getChartData($user->id, $isAdmin);

        return view('admin.dashboard', compact(
            'stock',
            'expenseValue',
            'notifications',
            'debts',
            'sales',
            'products',
            'totalOfSales',
            'dailySales',
            'dailySalesCount',
            'recentSales',
            'chartData',
            'isAdmin'
        ));
    }

    private function getChartData($userId, $isAdmin)
    {
        $baseProductSaleQuery = ProductSale::query();
        $baseExpenseQuery = Expense::query();
        $baseDebtQuery = Debt::query();

        if (!$isAdmin) {
            $baseProductSaleQuery->join('sales', 'product_sales.sale_id', '=', 'sales.id')
                                 ->where('sales.user_id', $userId);

            if (Schema::hasColumn('expenses', 'user_id')) {
                $baseExpenseQuery->where('user_id', $userId);
            }

            $baseDebtQuery->where('user_id', $userId);
        }

        $salesLast7Days = (clone $baseProductSaleQuery)
            ->selectRaw('DATE(product_sales.created_at) as date, COUNT(*) as count, SUM(product_sales.total_value) as total')
            ->where('product_sales.created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $salesByMonth = (clone $baseProductSaleQuery)
            ->selectRaw('YEAR(product_sales.created_at) as year, MONTH(product_sales.created_at) as month, SUM(product_sales.total_value) as total')
            ->where('product_sales.created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $topProducts = (clone $baseProductSaleQuery)
            ->selectRaw('product_sales.product_id, products.name as product_name, SUM(product_sales.quantity_of_pieces) as total_quantity, SUM(product_sales.total_value) as total_value')
            ->join('products', 'product_sales.product_id', '=', 'products.id')
            ->groupBy('product_sales.product_id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();

        $expensesByCategory = collect();
        try {
            $expensesByCategory = (clone $baseExpenseQuery)
                ->selectRaw('COALESCE(category, "Outros") as category, SUM(value) as total')
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->groupBy('category')
                ->orderBy('total', 'desc')
                ->get();
        } catch (\Exception $e) {
            $expensesByCategory = (clone $baseExpenseQuery)
                ->selectRaw('"Gastos Gerais" as category, SUM(value) as total')
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->get();
        }

        $debtsEvolution = (clone $baseDebtQuery)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(value) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $salesLast7Days = $this->fillMissingDays($salesLast7Days, 7);
        $debtsEvolution = $this->fillMissingDays($debtsEvolution, 30);

        return [
            'salesLast7Days' => [
                'labels' => $salesLast7Days->pluck('date')->map(fn($date) => Carbon::parse($date)->format('d/m')),
                'data' => $salesLast7Days->pluck('total'),
                'counts' => $salesLast7Days->pluck('count'),
            ],
            'salesByMonth' => [
                'labels' => $salesByMonth->map(fn($item) => Carbon::createFromDate($item->year, $item->month, 1)->format('M/Y')),
                'data' => $salesByMonth->pluck('total'),
            ],
            'topProducts' => [
                'labels' => $topProducts->pluck('product_name')->filter(),
                'data' => $topProducts->pluck('total_quantity'),
                'values' => $topProducts->pluck('total_value'),
            ],
            'expensesByCategory' => [
                'labels' => $expensesByCategory->pluck('category'),
                'data' => $expensesByCategory->pluck('total'),
            ],
            'debtsEvolution' => [
                'labels' => $debtsEvolution->pluck('date')->map(fn($date) => Carbon::parse($date)->format('d/m')),
                'data' => $debtsEvolution->pluck('total'),
                'counts' => $debtsEvolution->pluck('count'),
            ],
        ];
    }

    private function fillMissingDays($data, $days)
    {
        $result = collect();
        $startDate = Carbon::now()->subDays($days);

        for ($i = 0; $i < $days; $i++) {
            $currentDate = $startDate->copy()->addDays($i)->format('Y-m-d');
            $existingData = $data->firstWhere('date', $currentDate);

            if ($existingData) {
                $result->push($existingData);
            } else {
                $result->push((object)[
                    'date' => $currentDate,
                    'count' => 0,
                    'total' => 0
                ]);
            }
        }

        return $result;
    }
}
