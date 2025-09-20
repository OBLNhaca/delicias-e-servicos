<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8" />
    <title>Recibo</title>
    <style>
        * {
            font-family: 'Courier New', monospace;
            box-sizing: border-box;
        }

        body {
            margin: 40px;
            font-size: 14px;
            color: #000;
            background: #fff;
            position: relative;
        }

        .header,
        .footer {
            text-align: center;
        }

        .header h2 {
            margin-bottom: 5px;
            font-size: 22px;
            color: #000;
        }

        .header img.logo {
            width: 120px;
            margin-bottom: 10px;
        }

        .info,
        .content {
            margin-top: 20px;
        }

        .signature {
            margin-top: 150px;
            text-align: center;
            position: relative;
        }

        .signature-line {
            width: 250px;
            height: 1px;
            background: #333;
            margin: 0 auto 15px;
        }

        .date-text {
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 16px;
            color: #333;
            /* position: absolute;
            bottom: 10px;*/
            z-index: 2;
            font-size: .6em;
            transform: rotate(-25deg);
            margin-top: 2px;
            margin-left: 50px;
            font-style: italic;
            color: red;
        }

        .circle {
            width: 37px;
            height: 19px;
            background-color: #FFF;
            border-end-end-radius: 100%;
            position: absolute;
            left: 50%;
            top: 73px;
            transform: rotate(-25deg);
            z-index: 2;
        }

        .nuit {
            z-index: 2;
            transform: rotate(-25deg);
            font-size: .6em;
            margin-top: 25px;
            margin-left: 40px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            font-style: italic;
            font-size: 11px;
            color: #666;
        }


        .info p,
        .content p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }


        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 5em;
            color: rgba(0, 0, 0, 0.04);
            white-space: nowrap;
            z-index: 0;
        }



        table:nth-child(1) tr td:nth-child(1) {
            text-align: right !important;
        }

        table:nth-child(1) tr td:nth-child(2) {
            text-align: left !important;
        }
    </style>
</head>

<body>
    <div class="watermark">RECIBO</div>

    <!-- <div class="header">
        <img class="logo" src="{{ public_path('image/logo-documentos.png') }}" alt="Logo" />
        <h2>DELÍCIAS &amp; SERVIÇOS</h2>
        <p>NUIT: 40138421</p>
        <p>Maputo, Chamaculo C, Rua De Depósito, Q-47 Casa n<sup>o</sup> 7 R/c</p>
        <p>Tel: 875 085 616/877 530 404 | Email: ej.delserv@gmail.com</p>
    </div> -->

    <table class="">
        <tr>
            <td style="border: solid 1px #EFEFEF; width: 40%;">
                <div>
                    <img src="{{ public_path('image/logo-documentos.png') }}" alt="Logo" width="50%">
                </div>
            </td>
            <td style="border: solid 1px #EFEFEF;  width: 60%;">
                <div>
                    <h2>DELÍCIAS &amp; SERVIÇOS</h2>
                    <p>NUIT: 40138421</p>
                    <p>Maputo, Chamaculo C, Rua De Depósito, Q-47 Casa n<sup>o</sup> 7 R/c</p>
                    <p>Tel: 87 50 85 616/87 75 30 404 | Email: ej.delserv@gmail.com</p>
                </div>
            </td>
        </tr>
    </table>

    <div class="info">
        <p><strong>{{ $sale->type_of_document == 1 ? "Cotação" : "Recibo" }} Nº:</strong> {{ $sale->id }}</p>
        <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</p>
        <p><strong>Recebemos de:</strong> {{ $enterprise->name }}</p>
        <p><strong>Morada:</strong> {{ $enterprise->address }}</p>
        <p><strong>NUIT:</strong> {{ $enterprise->nuit }}</p>
    </div>

    <div class="content">
        <p><strong>Referente a:</strong> Venda de produtos/serviços conforme discriminado:</p>

        <table>
            <thead>
                <tr>
                    <th>Qtd</th>
                    <th>Descrição</th>
                    <th>Desc. (%)</th>
                    <th>Preço Unitário</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->productsSale as $product)
                <tr>
                    <td>{{ $product->quantity_of_pieces }}</td>
                    <td>{{ $products[$loop->index]->name }}</td>
                    <td>{{ $product->percentual_discount }}%</td>
                    <td>{{ number_format($products[$loop->index]->price, 2, ',', '.') }} MZN</td>
                    <td>{{ number_format($product->total_value, 2, ',', '.') }} MZN</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table style="margin-top: 20px;">
            <tbody>
                <tr>
                    <td class="right bold" colspan="4">Sub-Total:</td>
                    <td>{{ number_format($sale->value_of_sale + $sale->discount, 2, ',', '.') }} MZN</td>
                </tr>
                <tr>
                    <td class="right bold" colspan="4">IVA (16%):</td>
                    <td>{{ number_format($sale->iva, 2, ',', '.') }} MZN</td>
                </tr>
                <tr>
                    <td class="right bold" colspan="4">Desconto:</td>
                    <td>{{ number_format($sale->discount, 2, ',', '.') }} MZN</td>
                </tr>
                <tr>
                    <td class="right bold" colspan="4">Total Recebido:</td>
                    <td><strong>{{ number_format($sale->value_of_sale + $sale->iva, 2, ',', '.') }} MZN</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="signature">



        <p style="font-weight: 600;">O Vendedor</p>
        <div class="signature-line" style="margin-top: 20px;"></div>
        <div>
            <div class="circle"></div>
            <div class="nuit">NUIT: 40138421</div>
            <div class="date-text" style="">{{ now()->format('d') }} {{ now()->format('m') }} {{ now()->format('Y') }}</div>
            <img src="{{ public_path('image/carrimbo.jpeg') }}" alt="Carrimbo" style="
            width: 160px; 
            transform: rotate(-25deg); 
            opacity: 0.85;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: block;
            position: absolute;
            left: 40%;
            top: 30px;
            z-index: 1;
        " />
        </div>

    </div>

    <footer>
        Documento processado pelo computador
    </footer>
</body>

</html>