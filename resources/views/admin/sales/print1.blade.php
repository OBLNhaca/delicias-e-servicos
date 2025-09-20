<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo</title>
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
        }

        div:nth-child(1) {
            width: 100%;
            margin: auto;
        }

        .enterprise-info table {
            width: 100%;
            margin: auto;
        }

        table td {
            padding: 2px;
        }

        .enterprise-info table:nth-child(1) tr td:nth-child(1) {
            padding-right: 100px;
            text-transform: uppercase;
            text-align: center;
        }

        .customer-table table,
        .products-table table {
            width: 100%;
            margin: 20px auto;
            border: solid .5px;
            border-spacing: 0px;
        }

        .customer-table table td,
        .customer-table table th,
        .products-table table td,
        .products-table table th {
            border: solid .5px #222;
            padding: 10px;
        }

        .customer-table table th {
            text-align: start;
            background-color: #5555DE;
            color: #FFF;
        }

        tfoot tr td:nth-child(1) {
            border: none;
            text-align: end;
            padding-right: 20px;
        }

        .products-table table {
            border-left: none;
            border-bottom: none;
        }
    </style>
</head>

<body>
    <div>
        <div class="enterprise-info">
            <table>
                <tr>
                    <td>
                        <img src="{{ public_path('image/logo.png') }}" width="50%" alt="Logo" class="logo">
                    </td>
                    <td>
                        <strong>
                            {{ $sale->product_type == 1 ? "Recibo" : "Cotação" }}
                        </strong>
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong>NUIT</strong>
                    </td>
                    <td>
                        111233345562
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong>Endereço: </strong>Maputo, T3
                    </td>
                    <td>
                        <strong>Data: </strong> {{ $sale->sale_date }}
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong>Telefone: </strong> 825244151
                    </td>
                    <td>
                        <strong>{{ $sale->product_type == 1 ? "Recibo" : "Cotação" }} #: </strong> {{ $sale->id }}
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <strong>ID do cliente: </strong> {{ $sale->id }}
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong>{{ $sale->product_type == 1 ? "Recibo" : "Cotação" }} para: </strong>
                    </td>
                    <td>
                        <p><strong>Nome: </strong> Ozório Nhaca </p>
                        <p><strong>Empresa: </strong> Portal do Código </p>
                        <p><strong>Endereço: </strong> Cidade de Maputo </p>
                        <p><strong>Telefone: </strong> 825244151</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="customer-table">
            <table>
                <thead>
                    <tr>
                        <th>Vendedor</th>
                        <th>Data</th>
                        <th>Termos</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Ozório Nhaca</td>
                        <td>{{ $sale->sale_date }}</td>
                        <td>Nehum termo</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="products-table">
            <table>
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço Unitário</th>
                        <th>Quantidade</th>
                        <th>Quantia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->productsSale as $product)
                    <tr>
                        <td>{{ $products[$loop->index]->name }}</td>
                        <td>{{ number_format($products[$loop->index]->price, 2, ',', '.') }} MZN</td>
                        <td>{{ $product->quantity_of_pieces }}</td>
                        <td>{{ number_format($product->total_value, 2, ',', '.') }} MZN</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Sub Total</td>
                        <td>{{ number_format($sale->value_of_sale, 2, ',', '.') }} MZN</td>
                    </tr>
                    <tr>
                        <td colspan="3">IVA</td>
                        <td>{{ number_format($sale->iva, 2, ',', '.') }} MZN</td>
                    </tr>
                    <tr>
                        <td colspan="3">Desconto</td>
                        <td>{{ number_format($sale->discount, 2, ',', '.') }} MZN</td>
                    </tr>
                    <tr>
                        <td colspan="3">Total</td>
                        <td>{{ number_format($sale->value_of_sale + $sale->iva - $sale->discount, 2, ',', '.') }} MZN</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>

</html>
