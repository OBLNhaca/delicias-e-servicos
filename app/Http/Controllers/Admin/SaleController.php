<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SaleReceiptMail;
use App\Models\Debt;
use App\Models\Enterprise;
use App\Models\Notification;
use App\Models\Product;
use App\Models\ProductSale;
use App\Models\ProductStock;
use App\Models\Sale;
use App\Models\Stock;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class SaleController extends Controller
{
    public function index()
    {
        $stock = Stock::where('finished', 0)->first();

        $products = [];
        $notification  = "";
        $productsNotification = [];

        if ($stock != null) {
            // Buscar todos os ProductStock do stock atual com quantidade restante > 0
            $productStocks = ProductStock::where('stock_id', $stock->id)->get();

            foreach ($productStocks as $productStock) {
                $product = Product::find($productStock->product_id);

                if ($productStock->remaining_quantity > 0 && $product) {
                    $products[] = array_merge($product->toArray(), $productStock->toArray());
                } else if (auth()->user()->hasRole('admin') && $productStock->remaining_quantity == 0) {
                    $productsNotification[] = "O produto " . $product->name . " acabou. Por favor, reponha o stock.";
                }
            }

            if ($stock->remaining_itens <= $stock->min_itens && auth()->user()->hasRole('admin')) {
                $notification = "O presente estoque está quase esgotado. Por favor, reponha o estoque.";
            }
        } else if (auth()->user()->hasRole('admin')) {
            $notification = "O presente estoque esgotou. Por favor, reponha o estoque.";
        }

        return view('admin.sales.index', compact('products', 'notification', 'productsNotification'));
    }



    public function store(Request $request)
    {
        $stock = Stock::where('finished', 0)->first();
        $isDebt = $request->input('isDebt');

        $request->validate([
            'productsData' => 'required|json',
        ]);

        $productsData = json_decode($request->productsData, true);

        if (!array_key_exists(8, $productsData)) {
            return Redirect::back()->with('error', 'Nenhum produto selecionado');
        }

        try {
            DB::beginTransaction();

            $clientName = trim($productsData[2]);
            $address = $productsData[3];
            $nuit = $productsData[4];
            $type_of_document = $productsData[5];
            $debtValue = $isDebt == 1 ? $productsData[6] : 0;
            $phone = trim($productsData[7]);

            if ($isDebt == 1 && (empty($clientName) || empty($phone))) {
                return Redirect::back()->with('error', 'Para vendas com dívida, o nome e o contacto do cliente são obrigatórios.');
            }

            $enterprise = Enterprise::firstOrCreate(
                ['nuit' => $nuit],
                ['name' => $clientName, 'address' => $address, 'phone' => $phone]
            );

            $sale = new Sale();
            $sale->user_id = auth()->id();
            $sale->enterprise_id = $enterprise->id;
            $sale->sale_date = Carbon::now();
            $sale->quantity_of_pieces = 0;
            $sale->iva = $productsData[0];
            $sale->discount = $productsData[1];
            $sale->value_of_sale = 0;
            $sale->description = null;
            $sale->type_of_document = $type_of_document;
            $sale->save();

            $totalOfPieces = 0;
            $valueOfSale = 0;
            $discount = 0;
            $produtosParaRecibo = [];

            foreach ($productsData as $i => $productData) {
                if ($i < 8) continue;

                $product = Product::find($productData['id']);
                if (!$product) continue;

                $stockProduct = ProductStock::where('product_id', $product->id)
                    ->where('stock_id', $stock->id)
                    ->first();

                if (!$stockProduct) {
                    DB::rollBack();
                    return Redirect::back()->with('error', 'Produto não encontrado no stock: ' . $product->name);
                }

                if ($type_of_document != 1 && $productData['quantity'] > $stockProduct->remaining_quantity) {
                    DB::rollBack();
                    return Redirect::back()->with('error', 'Quantidade insuficiente em stock para o produto "' . $product->name . '". Restantes: ' . $stockProduct->remaining_quantity);
                }

                $productsSale = new ProductSale();
                $productsSale->product_id = $product->id;
                $productsSale->sale_id = $sale->id;
                $productsSale->quantity_of_pieces = $productData['quantity'];
                $productsSale->total_value = $productData['price'];
                $productsSale->percentual_discount = $productData['percentual_discount'];
                $productsSale->save();

                if ($type_of_document != 1) {
                    $stockProduct->remaining_quantity -= $productData['quantity'];
                    $stockProduct->save();
                }

                $totalOfPieces += $productData['quantity'];
                $valueOfSale += $productData['price'];
                $discount += ($stockProduct->sale_unitary_price * $productData['quantity']) - $productsSale->total_value;

                // Preparar array para recibo
                $produtosParaRecibo[] = [
                    'nome' => $product->name,
                    'qtd' => $productData['quantity'],
                    'subtotal' => $productsSale->total_value
                ];
            }

            $sale->discount = $discount;
            $sale->quantity_of_pieces = $totalOfPieces;
            $sale->value_of_sale = $valueOfSale;
            $sale->save();

            if ($type_of_document != 1 && $debtValue !== 0) {
                $debt = new Debt();
                $debt->user_id = auth()->id();
                $debt->enterprise_id = $enterprise->id;
                $debt->sale_id = $sale->id;
                $debt->value = $debtValue;
                $debt->save();

                $notification = new Notification();
                $notification->title = 'Dívida';
                $notification->content = $enterprise->name . ' contraíu uma dívida de ' . $debt->value . ' MZN | Contacto: ' . $enterprise->phone;
                $notification->state = 'unread';
                $notification->user_id = auth()->id();
                $notification->key = $debt->id;
                $notification->save();
            }

            if ($type_of_document != 1) {
                $stock->remaining_itens -= $totalOfPieces;
                $stock->obtained_value += $valueOfSale;
                $stock->finished = $stock->remaining_itens <= 0 ? 1 : 0;
                $stock->save();
            }

            DB::commit();


            try {
                $connector = new WindowsPrintConnector("XP58");
                $printer = new Printer($connector);

                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->setEmphasis(true);
                $printer->setDoubleStrike(true);
                $printer->text("==============================\n");
                $printer->text("    DELICIAS E SERVICOS       \n");
                $printer->setEmphasis(false);
                $printer->setDoubleStrike(false);
                $printer->text("    Maputo, Chamaculo C,      \n");
                $printer->text("   Rua De Deposito, Q-47     \n");
                $printer->text("        Casa no 7 R/c         \n");
                $printer->text("      N.U.I.T: 40138421       \n");
                $printer->text("Tel: 87 50 85 616/87 75 30 404\n");
                $printer->text(" Email: ej.delserv@gmail.com  \n");

                $printer->text("==============================\n");
                $printer->setDoubleStrike(false);
                $printer->setEmphasis(false);

                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->setEmphasis(true);
                if ($type_of_document == 1) {
                    $printer->text("        COTACAO              \n");
                } else {
                    $printer->text("      RECIBO DE VENDA        \n");
                }
                $printer->setEmphasis(false);
                $printer->text("------------------------------\n");

                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $docType = $type_of_document == 1 ? 'Cotacao' : 'Recibo';
                $printer->text($docType . ": #" . str_pad($sale->id, 6, '0', STR_PAD_LEFT) . "\n");
                $printer->text("Data: " . $sale->sale_date->format('d/m/Y') . " " . $sale->sale_date->format('H:i') . "\n");
                $printer->text("Vendedor: " . auth()->user()->name . "\n");

                if (!empty($enterprise->name)) {
                    $printer->text("------------------------------\n");
                    $printer->setEmphasis(true);
                    $printer->text("DADOS DO CLIENTE\n");
                    $printer->setEmphasis(false);
                    $printer->text("Cliente: " . substr($enterprise->name, 0, 25) . "\n");

                    if (!empty($enterprise->nuit)) {
                        $printer->text("NUIT: " . $enterprise->nuit . "\n");
                    }
                    if (!empty($enterprise->phone)) {
                        $printer->text("Tel: " . $enterprise->phone . "\n");
                    }
                    if (!empty($enterprise->address)) {
                        $printer->text("Morada: " . substr($enterprise->address, 0, 25) . "\n");
                    }
                }

                $printer->text("------------------------------\n");
                $printer->setEmphasis(true);
                $printer->text("PRODUTOS/SERVICOS\n");
                $printer->setEmphasis(false);
                $printer->text("------------------------------\n");
                $printer->text("ITEM             QTD    VALOR\n");
                $printer->text("------------------------------\n");

                $totalItems = 0;
                $subtotalSemDesconto = 0;

                foreach ($produtosParaRecibo as $p) {
                    $totalItems += $p['qtd'];
                    $subtotalSemDesconto += ($p['subtotal'] / $p['qtd']) * $p['qtd'];

                    $nome = substr($p['nome'], 0, 15);
                    $nome = str_pad($nome, 15);
                    $qtd = str_pad($p['qtd'], 3, " ", STR_PAD_LEFT);
                    $preco = str_pad(number_format($p['subtotal'], 2), 8, " ", STR_PAD_LEFT);

                    $printer->text($nome . " " . $qtd . " " . $preco . "\n");
                }

                $printer->text("------------------------------\n");

                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->text("Total de itens: " . $totalItems . "\n");
                $printer->text("\n");

                $valorPago = $request->input('amount', $valueOfSale);
                $paymentMethod = $request->input('payment_method', 'numerario');
                $troco = max(0, $valorPago - $valueOfSale);
                $divida = max(0, $valueOfSale - $valorPago);

                $printer->setJustification(Printer::JUSTIFY_RIGHT);

                $printer->text("Subtotal: MZN " . number_format($valueOfSale, 2) . "\n");

                if ($sale->discount > 0) {
                    $printer->text("Desconto: MZN " . number_format($sale->discount, 2) . "\n");
                }

                if ($sale->iva > 0) {
                    $printer->text("IVA (16%): MZN " . number_format($sale->iva, 2) . "\n");
                }

                $printer->text("------------------------------\n");
                $printer->setEmphasis(true);
                $printer->setDoubleStrike(true);
                $printer->text("TOTAL: MZN " . number_format($valueOfSale, 2) . "\n");
                $printer->setDoubleStrike(false);
                $printer->setEmphasis(false);
                $printer->text("------------------------------\n");

                if ($type_of_document != 1) {
                    $printer->setJustification(Printer::JUSTIFY_LEFT);
                    $printer->setEmphasis(true);
                    $printer->text("PAGAMENTO\n");
                    $printer->setEmphasis(false);

                    $methodNames = [
                        'numerario' => 'Dinheiro',
                        'emola' => 'E-Mola',
                        'mpesa' => 'M-Pesa',
                        'mkesh' => 'Mkesh'
                    ];

                    $methodDisplay = isset($methodNames[$paymentMethod]) ? $methodNames[$paymentMethod] : ucfirst($paymentMethod);
                    $printer->text("Metodo: " . $methodDisplay . "\n");
                    $printer->text("Valor Pago: MZN " . number_format($valorPago, 2) . "\n");

                    if ($troco > 0) {
                        $printer->text("Troco: MZN " . number_format($troco, 2) . "\n");
                    } elseif ($divida > 0) {
                        $printer->setEmphasis(true);
                        $printer->text("DIVIDA: MZN " . number_format($divida, 2) . "\n");
                        $printer->setEmphasis(false);
                        $printer->text("*** PAGAMENTO PENDENTE ***\n");
                    } else {
                        $printer->text("*** PAGO INTEGRALMENTE ***\n");
                    }
                    $printer->text("------------------------------\n");
                }

                $printer->setJustification(Printer::JUSTIFY_CENTER);

                if ($type_of_document == 1) {
                    $printer->setEmphasis(true);
                    $printer->text("*** DOCUMENTO COTACAO ***\n");
                    $printer->text("Validade: 30 dias\n");
                    $printer->setEmphasis(false);
                    $printer->text("------------------------------\n");
                }



                if ($type_of_document != 1) {
                    $printer->setEmphasis(true);
                    $printer->text("   Obrigado pela preferencia!  \n");
                    $printer->setEmphasis(false);
                    $printer->text("    Volte sempre!             \n");
                } else {
                    $printer->setEmphasis(true);
                    $printer->text("  Para confirmar a encomenda   \n");
                    $printer->text("     entre em contacto!        \n");
                    $printer->setEmphasis(false);
                }
                $printer->text("  Processado Por Computador   \n");

                $printer->text("------------------------------\n");

                $printer->text("Sistema: Vendas Nhaca\n");
                $printer->text("==============================\n");

                $printer->feed(2);
                $printer->cut(Printer::CUT_FULL, 3);
                $printer->close();
            } catch (\Exception $e) {
                Log::error("Erro ao imprimir recibo: " . $e->getMessage());
                Log::error("Stack trace: " . $e->getTraceAsString());

                try {
                    if (isset($printer)) {
                        $printer->close();
                    }
                } catch (\Exception $closeError) {
                    Log::error("Erro ao fechar impressora: " . $closeError->getMessage());
                }
            }


            $message = $type_of_document == 1 ? 'Cotaco criada com sucesso.' : 'Venda efectuada com sucesso.';
            return Redirect::back()->with('success', $message)->with('id', $sale->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return Redirect::back()->with('error', 'Erro ao efectuar a operação: ' . $e->getMessage());
        }
    }





    public function history(Request $request)
    {
        $user = auth()->user();

        // Base query respeitando permissões de usuário
        $query = $user->hasRole('admin')
            ? Sale::query()
            : Sale::where('user_id', $user->id);

        // Aplicar filtros se fornecidos
        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        if ($request->filled('client_name')) {
            $query->where('client_name', 'like', '%' . $request->client_name . '%');
        }

        if ($request->filled('document_type')) {
            $query->where('type_of_document', $request->document_type);
        }

        if ($request->filled('min_value')) {
            $query->whereRaw('(value_of_sale + iva - discount) >= ?', [$request->min_value]);
        }

        if ($request->filled('max_value')) {
            $query->whereRaw('(value_of_sale + iva - discount) <= ?', [$request->max_value]);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Aplicar ordenação
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        // Validar campos de ordenação permitidos
        $allowedSorts = ['id', 'sale_date', 'created_at', 'value_of_sale', 'client_name'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Paginação
        $perPage = $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 15;

        $sales = $query->paginate($perPage);

        return view('admin.sales.history', compact('sales'));
    }


    public function show(string $id)
    {
        $sale = Sale::with('productsSale')->findOrFail($id);
        $products  = [];
        $productsNames = [];
        $i = 0;

        foreach ($sale->productsSale as $product) {
            $products[$i++] = Product::find($product->product_id);
        }
        $i = 0;

        return view('admin.sales.show', compact('sale', 'products', 'i'));
    }

    public function print(string $id, string $showPdf = 'yes')
    {
        $sale = Sale::with('productsSale')->findOrFail($id);

        $enterprise = Enterprise::find($sale->enterprise_id);

        // dd($enterprise);

        $products  = [];
        $productsNames = [];
        $i = 0;

        foreach ($sale->productsSale as $product) {
            $products[$i++] = Product::find($product->product_id);
        }
        $i = 0;

        // dd($products);
        if ($showPdf === 'no') {
            return Redirect::back()
                ->with('showPdf', $showPdf)
                ->with('sale', $sale)
                ->with('products', $products)
                ->with('enterprise', $enterprise)
                ->with('i', $i);
        } elseif ($showPdf === 'yes') {
            $pdf = Pdf::loadView('admin.sales.print', compact('sale', 'products', 'enterprise', 'i'));
            return $pdf->stream('recibo_cotacao_' . date('d_m_y_h_i_s') . '.pdf', [
                'Attachment' => 0
            ]);
        } elseif ($showPdf === 'share') {
            $pdf = Pdf::loadView('admin.sales.print', compact('sale', 'products', 'enterprise', 'i'));

            $fileName = 'recibo_cotacao_' . date('d_m_y_h_i_s') . '.pdf';
            Storage::put('public/pdfs/' . $fileName, $pdf->output());

            // URL pública para o arquivo PDF
            $pdfUrl = asset('https://e25b-41-220-200-143.ngrok-free.app/storage/pdfs/' . $fileName);

            $whatsappLink = "https://wa.me/?text=" . urlencode("Segue o recibo de cotação: $pdfUrl");

            Storage::delete('public/pdfs/' . $fileName);
            // Redireciona para o WhatsApp
            return redirect($whatsappLink);
        }
    }


    public function sendEmail($id)
    {
        $sale = Sale::with('productsSale')->findOrFail($id);
        $enterprise = $sale->enterprise;

        // Exemplo de email fictício para o cliente
        $to = $enterprise->email ?? 'cliente@exemplo.com';

        Mail::to($to)->send(new SaleReceiptMail($sale));

        return back()->with('success', 'Recibo enviado por e-mail com sucesso!');
    }
}
