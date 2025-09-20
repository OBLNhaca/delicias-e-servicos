<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\BrokenProductsController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WarehouseController;
use App\Models\BrokenProduct;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/entrar', function () {
    return view('auth.login');
});




Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard',  [HomeController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard.index');


    Route::get('/sales/{id}/send-email', [SaleController::class, 'sendEmail'])->name('sales.sendEmail');

    Route::prefix('/notificacoes')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/{id}/detalhes', [NotificationController::class, 'show'])->name('notifications.show');
        Route::get('/registar', [NotificationController::class, 'create'])->name('notifications.create');
        Route::post('/', [NotificationController::class, 'store'])->name('notifications.store');
        Route::get('/{id}/editar', [NotificationController::class, 'edit'])->name('notifications.edit');
        Route::put('/{id}', [NotificationController::class, 'update'])->name('notifications.update');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categorias/{id}/detalhes', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('/categorias/registar-categoria', [CategoryController::class, 'create'])->name('categories.create');
        Route::get('/autoendrick/report/{date}/{type}', [ReportController::class, 'store'])->name('report');
        Route::post('/categorias', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categorias/{id}/editar', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categorias/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categorias/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');


        Route::get('/produtos', [ProductController::class, 'index'])->name('products.index');
        Route::get('/produtos/preco/{id}', [ProductController::class, 'price'])->name('products.price');
        Route::get('/produtos/{id}/detalhes', [ProductController::class, 'show'])->name('products.show');
        Route::get('/produtos/registar-produto', [ProductController::class, 'create'])->name('products.create');
        Route::post('/produtos', [ProductController::class, 'store'])->name('products.store');
        Route::get('/produtos/{id}/editar', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/produtos/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::get('/produtos/barcode/{barcode}', [ProductController::class, 'findByBarcode']);
        Route::get('/teste-recibo', [ProductController::class, 'imprimirRecibo']);

        Route::get('/desconto/maximo/{id}', [ProductController::class, 'checkDiscount'])->name('products.checkDiscount');
        Route::delete('/produtos/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/produtos/search', [ProductController::class, 'search']);

        Route::get('/armazem', [WarehouseController::class, 'index'])->name('warehouses.index');
        Route::get('/armazem/{id}/detalhes', [WarehouseController::class, 'show'])->name('warehouses.show');
        Route::get('/armazem/registar-produto', [WarehouseController::class, 'create'])->name('warehouses.create');
        Route::post('/armazem', [WarehouseController::class, 'store'])->name('warehouses.store');
        Route::get('/armazem/{id}/editar', [WarehouseController::class, 'edit'])->name('warehouses.edit');
        Route::put('/armazem/{id}', [WarehouseController::class, 'update'])->name('warehouses.update');
        Route::patch('/armazem/confirm/{id}', [WarehouseController::class, 'confirm'])->name('warehouses.confirm');
        Route::delete('armazem/{id}', [WarehouseController::class, 'destroy'])->name('warehouses.destroy');

        Route::prefix('/quebras')->group(function () {
            Route::get('/', [BrokenProductsController::class, 'index'])->name('broken-products.index');
            Route::get('procurar/{categoryId}', [BrokenProductsController::class, 'getByCategory'])->name('broken-products.getByCategory');
            Route::get('/{id}/detalhes', [BrokenProductsController::class, 'show'])->name('broken-products.show');
            Route::get('/registar', [BrokenProductsController::class, 'create'])->name('broken-products.create');
            Route::post('/', [BrokenProductsController::class, 'store'])->name('broken-products.store');
            Route::get('/{id}/editar', [BrokenProductsController::class, 'edit'])->name('broken-products.edit');
            Route::put('/{id}', [BrokenProductsController::class, 'update'])->name('broken-products.update');
            Route::delete('/{id}', [BrokenProductsController::class, 'destroy'])->name('broken-products.destroy');
        });



        Route::prefix('/dividas')->group(function () {
            Route::get('/', [DebtController::class, 'index'])->name('debts.index');
            Route::get('/{id}/detalhes', [DebtController::class, 'show'])->name('debts.show');
            Route::get('/registar', [DebtController::class, 'create'])->name('debts.create');
            Route::post('/', [DebtController::class, 'store'])->name('debts.store');
            Route::get('/{id}/editar', [DebtController::class, 'edit'])->name('debts.edit');
            Route::put('/{id}', [DebtController::class, 'update'])->name('debts.update');
            Route::delete('/{id}', [DebtController::class, 'destroy'])->name('debts.destroy');
        });

        Route::get('/estoques', [StockController::class, 'index'])->name('stocks.index');
        Route::get('/estoques/registar-estoque', [StockController::class, 'create'])->name('stocks.create');
        Route::post('/estoques', [StockController::class, 'store'])->name('stocks.store');
        Route::get('/estoque/{stock}/detalhes-do-estoque', [StockController::class, 'show'])->name('stocks.show');
        Route::get('/estoques/{stock}/ajustar-stock', [StockController::class, 'edit'])->name('stocks.ajustStocks');
        Route::delete('/estoque/{id}', [StockController::class, 'destroy'])->name('stocks.destroy');

        Route::get('/estoques/{stock_id}/{product_id}/ajustar-produto', [StockController::class, 'ajustProductsForm'])->name('stocks.ajustProductsForm');
        Route::put('/estoques/{id}', [StockController::class, 'ajustProducts'])->name('stocks.ajustProducts');

        Route::get('/despesas', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::get('/despesas/registar-despesa', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/despesas', [ExpenseController::class, 'store'])->name('expenses.store');

        Route::get('/cotacoes', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/cotacoes/{id}/detalhes', [InvoiceController::class, 'show'])->name('invoices.show');
    });

    Route::get('/produtos/{id}', [ProductController::class, 'showSelecedProduct'])->name('products.showSelectedProduct');


    Route::get('/vendas/painel-de-vendas', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/vendas/historico', [SaleController::class, 'history'])->name('sales.history');
    Route::post('/vendas', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/vendas/{id}/detalhes-da-venda', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/vendas/{id}/{showPdf}/imprimir', [SaleController::class, 'print'])->name('sales.print');
});

require __DIR__ . '/auth.php';
