<style>
    /* =============================================================================
       MODAL STYLES
    ============================================================================= */
    .custom-width {
        max-width: 900px;
    }

    .modal-content {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        border-radius: 12px 12px 0 0;
        padding: 20px 24px;
    }

    .modal-title {
        font-weight: 600;
        font-size: 18px;
        letter-spacing: 0.5px;
    }

    .modal-body {
        padding: 24px;
        background: white;
        position: relative;
    }

    .modal-footer {
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        border-radius: 0 0 12px 12px;
        padding: 16px 24px;
    }

    /* =============================================================================
       WATERMARK
    ============================================================================= */
    .watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 4.5em;
        font-weight: 900;
        color: rgba(0, 123, 255, 0.04);
        white-space: nowrap;
        z-index: 0;
        user-select: none;
        pointer-events: none;
        font-family: 'Arial', sans-serif;
        letter-spacing: 4px;
    }

    .main {
        position: relative;
        z-index: 1;
    }

    /* =============================================================================
       COMPANY HEADER SECTION
    ============================================================================= */
    .company-header-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        overflow: hidden;
    }

    .company-header-table td {
        border: 1px solid #e9ecef;
        padding: 20px;
        vertical-align: middle;
    }

    .logo-cell {
        width: 40%;
        text-align: center;
        background: #f8f9fa;
    }

    .logo-cell img {
        max-width: 100px;
        height: auto;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    }

    .company-info-cell {
        width: 60%;
        background: white;
    }

    .company-info-cell h2 {
        margin: 0 0 12px 0;
        font-size: 20px;
        font-weight: 700;
        color: #007bff;
        letter-spacing: 1px;
    }

    .company-info-cell p {
        margin: 4px 0;
        font-size: 13px;
        color: #495057;
        line-height: 1.4;
    }

    /* =============================================================================
       RECEIPT INFO SECTION
    ============================================================================= */
    .info {
        margin: 24px 0;
        padding: 16px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #007bff;
    }

    .info p {
        margin: 6px 0;
        font-size: 14px;
        color: #495057;
    }

    .info strong {
        color: #212529;
        font-weight: 600;
    }

    /* =============================================================================
       CONTENT SECTION
    ============================================================================= */
    .content {
        margin: 24px 0;
    }

    .content > p {
        margin-bottom: 16px;
        font-size: 14px;
        color: #495057;
        font-weight: 500;
    }

    /* =============================================================================
       TABLES
    ============================================================================= */
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 16px 0;
        background: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border-radius: 6px;
        overflow: hidden;
    }

    th {
        background: #007bff;
        color: white;
        padding: 12px 10px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #e9ecef;
        font-size: 13px;
        color: #495057;
    }

    tbody tr:hover {
        background: #f8f9fa;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    /* Summary table specific styles */
    .summary-table {
        margin-top: 20px;
        border: none;
        box-shadow: none;
    }

    .summary-table td {
        border: none;
        border-bottom: 1px solid #e9ecef;
        padding: 8px 10px;
    }

    .summary-table tr:last-child {
        background: #007bff;
        color: white;
        font-weight: 600;
    }

    .summary-table tr:last-child td {
        border-bottom: none;
        color: white;
    }

    .right {
        text-align: right;
    }

    .bold {
        font-weight: 600;
    }

    /* =============================================================================
       SIGNATURE SECTION
    ============================================================================= */
    .signature {
        margin-top: 60px;
        text-align: center;
        position: relative;
    }

    .signature-line {
        width: 200px;
        height: 1px;
        background: #333;
        margin: 0 auto 12px;
    }

    .date-text {
        font-weight: 600;
        font-size: 11px;
        color: #dc3545;
        transform: rotate(-25deg);
        font-style: italic;
        position: absolute;
        bottom: 20px;
        left: 60%;
        z-index: 2;
    }

    .circle {
        width: 35px;
        height: 18px;
        background-color: white;
        border-radius: 0 0 100% 100%;
        position: absolute;
        left: 58%;
        top: 15px;
        transform: rotate(-25deg);
        z-index: 2;
    }

    .nuit {
        font-size: 11px;
        color: #495057;
        transform: rotate(-25deg);
        font-family: 'Courier New', monospace;
        position: absolute;
        bottom: 35px;
        left: 55%;
        z-index: 2;
    }

    /* =============================================================================
       FOOTER
    ============================================================================= */
    footer {
        margin-top: 40px;
        text-align: center;
        font-style: italic;
        font-size: 11px;
        color: #6c757d;
        border-top: 1px solid #e9ecef;
        padding-top: 16px;
    }

    /* =============================================================================
       BUTTONS
    ============================================================================= */
    .btn {
        font-weight: 500;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 14px;
        transition: all 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
        border: none;
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        border: none;
    }

    .btn-secondary {
        background: #6c757d;
        border: none;
    }

    /* =============================================================================
       RESPONSIVE DESIGN
    ============================================================================= */
    @media (max-width: 768px) {
        .custom-width {
            max-width: 95%;
            margin: 10px auto;
        }

        .modal-body {
            padding: 16px;
        }

        .company-header-table td {
            padding: 12px;
        }

        .company-info-cell h2 {
            font-size: 18px;
        }

        table {
            font-size: 12px;
        }

        th, td {
            padding: 8px 6px;
        }

        .watermark {
            font-size: 3em;
        }

        .btn-group {
            flex-direction: column;
            gap: 8px;
        }

        .btn-group .btn {
            width: 100%;
        }
    }

    /* =============================================================================
       PRINT STYLES
    ============================================================================= */
    @media print {
        .modal-header,
        .modal-footer {
            display: none;
        }

        .modal-body {
            padding: 0;
        }

        .watermark {
            color: rgba(0, 123, 255, 0.08);
        }
    }
</style>

<!-- Modal -->
<div class="modal fade" id="saleModal" tabindex="-1" aria-labelledby="saleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg custom-width">
        <div class="modal-content shadow rounded">
            <div class="modal-header">
                <h3 class="modal-title text-uppercase" id="saleModalLabel">
                    <i class="mdi mdi-receipt-text-outline me-2"></i> Recibo de Venda
                </h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            @if(session('sale') && session('enterprise'))
            <div class="modal-body">
                <div class="main">
                    <div class="watermark">DELÍCIAS E SERVIÇOS</div>

                    <!-- Company Header -->
                    <table class="company-header-table">
                        <tr>
                            <td class="logo-cell">
                                <img src="{{ asset('image/logo-documentos.png') }}" alt="Logo da Empresa">
                            </td>
                            <td class="company-info-cell">
                                <h2>DELÍCIAS &amp; SERVIÇOS</h2>
                                <p><strong>NUIT:</strong> 40138421</p>
                                <p><strong>Endereço:</strong> Maputo, Chamaculo C, Rua De Depósito, Q-47 Casa n<sup>o</sup> 7 R/c</p>
                                <p><strong>Contactos:</strong> 87 50 85 616 / 87 75 30 404</p>
                                <p><strong>Email:</strong> ej.delserv@gmail.com</p>
                            </td>
                        </tr>
                    </table>

                    <!-- Receipt Information -->
                    <div class="info">
                        <p><strong>{{ session('sale')->type_of_document == 1 ? "Cotação" : "Recibo" }} Nº:</strong> {{ str_pad(session('sale')->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p><strong>Data de Emissão:</strong> {{ \Carbon\Carbon::parse(session('sale')->sale_date)->format('d/m/Y H:i') }}</p>
                        <p><strong>Cliente:</strong> {{ session('enterprise')->name ?: 'Cliente Geral' }}</p>
                        <p><strong>Endereço:</strong> {{ session('enterprise')->address ?: 'N/A' }}</p>
                        <p><strong>NUIT:</strong> {{ session('enterprise')->nuit ?: 'N/A' }}</p>
                        <p><strong>Telefone:</strong> {{ session('enterprise')->phone ?: 'N/A' }}</p>
                    </div>

                    <!-- Products/Services Content -->
                    <div class="content">
                        <p><strong>Discriminação dos produtos/serviços:</strong></p>

                        <table>
                            <thead>
                                <tr>
                                    <th>Qtd</th>
                                    <th>Descrição</th>
                                    <th>Desc. (%)</th>
                                    <th>Preço Unit.</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session('sale')->productsSale as $product)
                                <tr>
                                    <td>{{ $product->quantity_of_pieces }}</td>
                                    <td>{{ session('products')[$loop->index]->name }}</td>
                                    <td>{{ $product->percentual_discount }}%</td>
                                    <td>{{ number_format(session('products')[$loop->index]->price, 2, ',', '.') }} MZN</td>
                                    <td class="bold">{{ number_format($product->total_value, 2, ',', '.') }} MZN</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Summary Table -->
                        <table class="summary-table">
                            <tbody>
                                <tr>
                                    <td class="right bold" colspan="4">Sub-Total:</td>
                                    <td class="bold">{{ number_format(session('sale')->value_of_sale + session('sale')->discount, 2, ',', '.')  }} MZN</td>
                                </tr>
                                <tr>
                                    <td class="right bold" colspan="4">IVA (16%):</td>
                                    <td class="bold">{{ number_format(session('sale')->iva, 2, ',', '.') }} MZN</td>
                                </tr>
                                <tr>
                                    <td class="right bold" colspan="4">Desconto:</td>
                                    <td class="bold">{{ number_format(session('sale')->discount, 2, ',', '.') }} MZN</td>
                                </tr>
                                <tr>
                                    <td class="right bold" colspan="4">Total Recebido:</td>
                                    <td class="bold">{{ number_format(session('sale')->value_of_sale + session('sale')->iva, 2, ',', '.') }} MZN</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Signature Section -->
                    <div class="signature">
                        <div class="signature-line"></div>
                        <p>Assinatura e Carimbo</p>
                        <div class="circle"></div>
                        <div class="date-text">{{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
                        <div class="nuit">NUIT: 40138421</div>
                    </div>

                    <footer>
                        Documento processado por computador - {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
                    </footer>
                </div>
            </div>
            @endif

            <!-- Modal Footer -->
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close-circle-outline me-1"></i> Fechar
                </button>

                <div class="btn-group">
                    <a class="btn btn-primary" href="{{ route('sales.print', [session('sale')->id, 'yes']) }}" target="_blank">
                        <i class="mdi mdi-printer me-1"></i> Imprimir
                    </a>

                    <a href="{{ route('sales.sendEmail', session('sale')->id) }}" class="btn btn-success">
                        <i class="mdi mdi-email-send-outline me-1"></i> Enviar Email
                    </a>

                    <a href="https://wa.me/?text={{ urlencode('Veja o seu recibo aqui: ' . route('sales.print', [session('sale')->id, 'yes'])) }}"
                        target="_blank"
                        class="btn btn-success">
                        <i class="mdi mdi-whatsapp me-1"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalElement = document.getElementById('saleModal');
        if (modalElement) {
            var modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    });
</script>