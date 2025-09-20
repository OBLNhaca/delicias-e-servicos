<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Relatório Financeiro</title>
    <style>
        * {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-size: 12px;
            color: #222;
            padding: 20px;
            background-color: #fff;
        }

        header {
            text-align: center;
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        header h1 {
            color: #a58417;
            font-size: 20px;
            margin-bottom: 3px;
        }

        header p {
            font-size: 12px;
            color: #555;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            background-color: #f2f0e9;
            padding: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #a58417;
            border-left: 5px solid #a58417;
            margin-bottom: 10px;
        }

        .info p {
            margin-bottom: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 6px 4px;
            text-align: center;
        }

        table th {
            background-color: #a58417;
            color: white;
            font-size: 12px;
        }

        .summary-list li {
            margin-bottom: 5px;
        }

        .signature {
            margin-top: 180px;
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
            font-size: .7em;
            transform: rotate(-25deg);
            margin-top: -1px;
            margin-left: 25px;
            font-style: italic;
            color: red;
        }

        .circle{
            width: 37px;
            height: 20px;
            background-color: #FFF;
            border-end-end-radius: 100%;
            position: absolute;
            left: 48%;
            top: 73px;
            transform: rotate(-25deg);
            z-index: 2;
        }

        .nuit {
            z-index: 2;
            transform: rotate(-25deg);
            font-size: .6em;
            margin-top: 30px;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            font-style: italic;
            font-size: 11px;
            color: #666;
        }

        header div {
            display: inline-block;
        }

        table:nth-child(1) td {
            border: solid 1px #EFEFEF;
        }

        table:nth-child(1) tr td:nth-child(1) {
            text-align: center !important;
        }

        table:nth-child(1) tr td:nth-child(2) {
            text-align: left !important;
        }
    </style>
</head>

<body>

    <table>
        <tr>
            <td>
                <div>
                    <img src="{{ public_path('image/logo-documentos.png') }}" alt="Logo" width="30%">
                </div>
            </td>
            <td>
                <div>
                    <h1>DELÍCIAS E SERVIÇOS</h1>
                    <p>Maputo, Chamaculo C, Rua De Depósito, Q-47 Casa n<sup>o</sup> 7 R/c | NUIT: 40138421 | Tel: 87 50 85 616/87 75 30 404</p>
                    <p>Email: ej.delserv@gmail.com</p>
                </div>
            </td>
        </tr>
    </table>

    <div class="section info">
        <p><strong>Assunto:</strong> {{ $title }}</p>
        <p>Prezados(as),</p>
        <p>Encaminho para análise o relatório financeiro do mês de <strong>{{ $month }}</strong>
            @if (request()->route('type') === "week")
            (semana de {{ $date }})
            @elseif (request()->route('type')==="day")
            (dia {{ $date }})
            @endif.
        </p>
        <p>Este relatório resume os resultados financeiros obtidos e serve como base para a tomada de decisões.</p>
    </div>

    <div class="section">
        <div class="section-title">Resumo Geral</div>
        <ul class="summary-list">
            <li><strong>Total em Vendas:</strong> {{ $monthly_sales }} MZN</li>
            <li><strong>Total em Despesas:</strong> {{ $total_expense_value }} MZN</li>
            <li><strong>Total em Dívidas:</strong> {{ $total_debts_value }} MZN</li>
            <li><strong>
                    @switch(request()->route('type'))
                    @case("day") Lucro Diário: @break
                    @case("week") Lucro Semanal: @break
                    @default Lucro Mensal:
                    @endswitch
                </strong> {{ $profit }} MZN</li>
        </ul>
    </div>

    <div class="section">
        <div class="section-title">Vendas</div>
        <table>
            <thead>
                <tr>
                    <th>Produto/Serviço</th>
                    <th>Preço Unitário</th>
                    <th>Quantidade</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($product_sales as $ps)
                <tr>
                    <td>{{ $ps->name }}</td>
                    <td>{{ $ps->price }}</td>
                    <td>{{ $ps->total_quantity }}</td>
                    <td>{{ $ps->total_value }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Despesas</div>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Descrição</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $exp)
                <tr>
                    <td>{{ $exp->expense_type }}</td>
                    <td>{{ $exp->description ?? '-----------' }}</td>
                    <td>{{ number_format($exp->value, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Quebras</div>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Preço Unitário</th>
                    <th>Preço Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($broken_products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ number_format($product->price, 2, ',', '.') }}</td>
                    <td>{{ number_format($product->price * $product->quantity, 2, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">Sem registros de quebras neste período.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Dívidas</div>
        <table>
            <thead>
                <tr>
                    <th>Credor</th>
                    <th>Devedor</th>
                    <th>Descrição</th>
                    <th>Pago</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($debts as $debt)
                <tr>
                    <td>{{ $debt->user_name }}</td>
                    <td>{{ $debt->enterprise_name }}</td>
                    <td>{{ $debt->description }}</td>
                    <td>{{ $debt->paid === 1 ? 'Sim' : 'Não' }}</td>
                    <td>{{ number_format($debt->value, 2, ',', '.') }} MZN</td>
                </tr>
                @endforeach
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