@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Registar Produto')

@section('content')
<style>
    body,
    input,
    textarea,
    button,
    label,
    select {
        font-family: 'Inter', sans-serif;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    label {
        font-weight: 600;
        color: #444;
        display: block;
        margin-bottom: 0.5rem;
    }

    input.form-control,
    textarea.form-control,
    select.form-select {
        border-radius: 0.4rem;
        border: 1.5px solid #ced4da;
        padding: 0.6rem 0.8rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        width: 100%;
    }

    input.form-control:focus,
    textarea.form-control:focus,
    select.form-select:focus {
        outline: none;
        border-color: #6610f2;
        box-shadow: 0 0 8px rgba(102, 16, 242, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #6f42c1, #6610f2);
        border: none;
        font-weight: 600;
        padding: 0.55rem 1.2rem;
        font-size: 1.1rem;
        border-radius: 0.45rem;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a379f, #520ecc);
        box-shadow: 0 6px 12px rgba(82, 14, 204, 0.45);
    }

    .text-danger {
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }

    .card {
        border-radius: 0.6rem;
        box-shadow: 0 6px 18px rgb(0 0 0 / 0.08);
        padding: 2rem;
        margin: 2rem auto;
        background: #fff;
    }

    .card-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 1.5rem;
    }

    /* Barcode Scanner Styles */
    .barcode-container {
        position: relative;
        margin-bottom: 1.25rem;
    }

    .barcode-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .barcode-input-group {
        position: relative;
        flex: 1;
    }

    .barcode-input {
        padding-right: 3rem;
        border: 2px solid #6610f2;
        border-radius: 0.4rem;
        font-weight: 500;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
    }

    .barcode-input:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 12px rgba(102, 16, 242, 0.3);
    }

    .barcode-icon {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6610f2;
        font-size: 1.5rem;
        pointer-events: none;
    }

    .scanner-btn {
        background: linear-gradient(135deg, #17a2b8, #138496);
        color: white;
        border: none;
        border-radius: 0.4rem;
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
        box-shadow: 0 3px 8px rgba(23, 162, 184, 0.3);
    }

    .scanner-btn:hover {
        background: linear-gradient(135deg, #138496, #117a8b);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(19, 132, 150, 0.4);
    }

    .scanner-btn.active {
        background: linear-gradient(135deg, #dc3545, #c82333);
    }

    .scanner-btn.active:hover {
        background: linear-gradient(135deg, #c82333, #bd2130);
    }

    .scanner-status {
        padding: 0.4rem 0.8rem;
        border-radius: 0.3rem;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s ease;
        min-width: 80px;
        text-align: center;
    }

    .scanner-status.active {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        animation: pulse 2s infinite;
    }

    .scanner-status.inactive {
        background: #f8f9fa;
        color: #6c757d;
        border: 1px solid #dee2e6;
    }

    /* Camera Preview */
    .scanner-container {
        display: none;
        position: relative;
        width: 100%;
        max-width: 400px;
        margin: 1rem auto;
        border-radius: 0.6rem;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        border: 3px solid #6610f2;
    }

    .scanner-container.active {
        display: block;
        animation: slideDown 0.4s ease-out;
    }

    .scanner-container video {
        width: 100%;
        height: auto;
        display: block;
    }

    .scanner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(102, 16, 242, 0.1) 0%, rgba(111, 66, 193, 0.1) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .scanner-frame {
        width: 250px;
        height: 120px;
        border: 3px solid #6610f2;
        border-radius: 0.5rem;
        position: relative;
        background: rgba(255, 255, 255, 0.1);
    }

    .scanner-frame::before,
    .scanner-frame::after {
        content: '';
        position: absolute;
        width: 25px;
        height: 25px;
        border: 3px solid white;
    }

    .scanner-frame::before {
        top: -3px;
        left: -3px;
        border-right: none;
        border-bottom: none;
        border-top-left-radius: 0.5rem;
    }

    .scanner-frame::after {
        bottom: -3px;
        right: -3px;
        border-left: none;
        border-top: none;
        border-bottom-right-radius: 0.5rem;
    }

    .scanner-instructions {
        position: absolute;
        bottom: 1rem;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 1.5rem;
        font-size: 0.85rem;
        font-weight: 500;
    }

    /* Generate barcode button */
    .generate-btn {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        color: #212529;
        border: none;
        border-radius: 0.4rem;
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
        box-shadow: 0 3px 8px rgba(255, 193, 7, 0.3);
    }

    .generate-btn:hover {
        background: linear-gradient(135deg, #e0a800, #d39e00);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(224, 168, 0, 0.4);
    }

    /* Animations */
    @keyframes pulse {
        0%, 100% { 
            opacity: 1; 
            transform: scale(1);
        }
        50% { 
            opacity: 0.8; 
            transform: scale(1.05);
        }
    }

    @keyframes slideDown {
        from { 
            opacity: 0; 
            transform: translateY(-20px) scale(0.95); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0) scale(1); 
        }
    }

    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: scale(0.9); 
        }
        to { 
            opacity: 1; 
            transform: scale(1); 
        }
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .barcode-input-wrapper {
            flex-direction: column;
        }

        .scanner-btn,
        .generate-btn {
            width: 100%;
            justify-content: center;
        }

        .scanner-status {
            width: 100%;
        }

        .scanner-frame {
            width: 200px;
            height: 100px;
        }
    }

    /* Success animation for barcode input */
    .barcode-success {
        animation: successPulse 0.6s ease-out;
        border-color: #28a745 !important;
        background-color: rgba(40, 167, 69, 0.1);
    }

    @keyframes successPulse {
        0% { 
            transform: scale(1); 
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
        }
        50% { 
            transform: scale(1.05); 
            box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
        }
        100% { 
            transform: scale(1); 
            box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
        }
    }
</style>

<div class="col-12 col-md-12">
    @if($message = Session('success'))
    <div class="alert alert-success">
        <strong>{{ $message }}</strong>
    </div>
    @elseif ($message = Session('error'))
    <div class="alert alert-danger">
        <strong>{{ $message }}</strong>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Registo de Produtos e Serviços</h4>
            <form method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="categoryId">Categoria</label>
                            <select name="category_id" id="categoryId" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Escolha a categoria</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="type">Serviço ou produto?</label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                                <option value="">Escolha o tipo</option>
                                <option value="product" {{ old('type') == 'product' ? 'selected' : '' }}>Produto</option>
                                <option value="service" {{ old('type') == 'service' ? 'selected' : '' }}>Serviço</option>
                            </select>
                            @error('type')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="productName">Nome do Produto ou Serviço</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="productName" name="name" placeholder="Produto/Serviço" value="{{ old('name') }}">
                            @error('name')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="reference">Referência</label>
                            <input type="text" class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" placeholder="Referência" value="{{ old('reference') }}">
                            @error('reference')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Barcode Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="barcode-container">
                            <label for="barcode">Código de Barras</label>
                            <div class="barcode-input-wrapper">
                                <div class="barcode-input-group">
                                    <input type="text" 
                                           class="form-control barcode-input @error('barcode') is-invalid @enderror" 
                                           id="barcode" 
                                           name="barcode" 
                                           placeholder="Digite, escaneie ou gere um código de barras..."
                                           value="{{ old('barcode') }}"
                                           autocomplete="off" autofocus>
                                    <i class="mdi mdi-barcode barcode-icon"></i>
                                </div>
                                <button type="button" class="scanner-btn" id="toggleScanner">
                                    <i class="mdi mdi-camera"></i>
                                    <span>Scanner</span>
                                </button>
                                <button type="button" class="generate-btn" id="generateBarcode">
                                    <i class="mdi mdi-auto-fix"></i>
                                    <span>Gerar</span>
                                </button>
                                <span class="scanner-status inactive" id="scannerStatus">Inativo</span>
                            </div>
                            @error('barcode')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                            
                            <!-- Camera Preview Container -->
                            <div class="scanner-container" id="scannerContainer">
                                <div class="scanner-overlay">
                                    <div class="scanner-frame"></div>
                                </div>
                                <div class="scanner-instructions">
                                    Posicione o código de barras dentro da moldura
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label for="description">Descrição</label>
                            <textarea name="description" id="description" placeholder="Descrição" class="form-control @error('description') is-invalid @enderror" rows="6">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Registar
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Include Quagga.js for barcode scanning -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>

<script>
    // Barcode Scanner for Product Registration
    class ProductBarcodeScanner {
        constructor() {
            this.isScanning = false;
            this.scanner = null;
            this.init();
        }
        
        init() {
            const barcodeInput = document.getElementById('barcode');
            const toggleBtn = document.getElementById('toggleScanner');
            const generateBtn = document.getElementById('generateBarcode');
            const scannerContainer = document.getElementById('scannerContainer');
            const statusIndicator = document.getElementById('scannerStatus');
            
            // Manual barcode input handling
            barcodeInput.addEventListener('input', (e) => {
                this.validateBarcode(e.target.value);
            });
            
            // Handle physical barcode scanner input (usually ends with Enter)
            barcodeInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const barcode = barcodeInput.value.trim();
                    if (barcode) {
                        this.processBarcodeInput(barcode);
                    }
                }
            });
            
            // Scanner toggle button
            toggleBtn.addEventListener('click', () => {
                if (this.isScanning) {
                    this.stopScanner();
                } else {
                    this.startScanner();
                }
            });
            
            // Generate barcode button
            generateBtn.addEventListener('click', () => {
                this.generateBarcode();
            });
        }
        
        validateBarcode(barcode) {
            const input = document.getElementById('barcode');
            
            // Remove any non-numeric characters for validation
            const cleanBarcode = barcode.replace(/[^0-9]/g, '');
            
            if (cleanBarcode.length >= 8 && cleanBarcode.length <= 14) {
                input.classList.remove('is-invalid');
                input.classList.add('barcode-success');
                
                // Remove success class after animation
                setTimeout(() => {
                    input.classList.remove('barcode-success');
                }, 600);
            }
        }
        
        processBarcodeInput(barcode) {
            const input = document.getElementById('barcode');
            
            // Trigger success animation
            input.classList.add('barcode-success');
            setTimeout(() => {
                input.classList.remove('barcode-success');
            }, 600);
            
            // Here you could add additional validation or processing
            console.log('Código de barras processado:', barcode);
        }
        
        async startScanner() {
            const scannerContainer = document.getElementById('scannerContainer');
            const statusIndicator = document.getElementById('scannerStatus');
            const toggleBtn = document.getElementById('toggleScanner');
            
            try {
                scannerContainer.classList.add('active');
                statusIndicator.textContent = 'Ativo';
                statusIndicator.className = 'scanner-status active';
                toggleBtn.innerHTML = '<i class="mdi mdi-stop"></i><span>Parar</span>';
                toggleBtn.classList.add('active');
                
                await this.initQuagga();
                this.isScanning = true;
                
            } catch (error) {
                console.error('Erro ao iniciar scanner:', error);
                alert('Erro ao acessar a câmera. Verifique as permissões do navegador.');
                this.stopScanner();
            }
        }
        
        stopScanner() {
            const scannerContainer = document.getElementById('scannerContainer');
            const statusIndicator = document.getElementById('scannerStatus');
            const toggleBtn = document.getElementById('toggleScanner');
            
            if (this.scanner) {
                Quagga.stop();
                this.scanner = null;
            }
            
            scannerContainer.classList.remove('active');
            statusIndicator.textContent = 'Inativo';
            statusIndicator.className = 'scanner-status inactive';
            toggleBtn.innerHTML = '<i class="mdi mdi-camera"></i><span>Scanner</span>';
            toggleBtn.classList.remove('active');
            this.isScanning = false;
        }
        
        initQuagga() {
            return new Promise((resolve, reject) => {
                Quagga.init({
                    inputStream: {
                        name: "Live",
                        type: "LiveStream",
                        target: document.querySelector('#scannerContainer'),
                        constraints: {
                            width: 400,
                            height: 300,
                            facingMode: "environment"
                        }
                    },
                    locator: {
                        patchSize: "medium",
                        halfSample: true
                    },
                    numOfWorkers: 2,
                    decoder: {
                        readers: [
                            "code_128_reader",
                            "ean_reader", 
                            "ean_8_reader",
                            "code_39_reader",
                            "code_39_vin_reader",
                            "codabar_reader",
                            "upc_reader",
                            "upc_e_reader",
                            "i2of5_reader"
                        ]
                    },
                    locate: true
                }, (err) => {
                    if (err) {
                        reject(err);
                        return;
                    }
                    
                    Quagga.start();
                    resolve();
                });
                
                // Handle barcode detection
                Quagga.onDetected((data) => {
                    const barcode = data.codeResult.code;
                    this.processBarcodeDetection(barcode);
                    this.stopScanner();
                });
            });
        }
        
        processBarcodeDetection(barcode) {
            const barcodeInput = document.getElementById('barcode');
            barcodeInput.value = barcode;
            
            // Trigger success animation
            barcodeInput.classList.add('barcode-success');
            setTimeout(() => {
                barcodeInput.classList.remove('barcode-success');
            }, 600);
            
            // Process the barcode
            this.processBarcodeInput(barcode);
        }
        
        generateBarcode() {
            // Generate a random 13-digit EAN barcode
            const timestamp = Date.now().toString();
            const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
            const baseCode = (timestamp.slice(-9) + random).slice(0, 12);
            
            // Calculate EAN-13 check digit
            let sum = 0;
            for (let i = 0; i < 12; i++) {
                sum += parseInt(baseCode[i]) * (i % 2 === 0 ? 1 : 3);
            }
            const checkDigit = (10 - (sum % 10)) % 10;
            
            const generatedBarcode = baseCode + checkDigit;
            const barcodeInput = document.getElementById('barcode');
            
            barcodeInput.value = generatedBarcode;
            
            // Trigger success animation
            barcodeInput.classList.add('barcode-success');
            setTimeout(() => {
                barcodeInput.classList.remove('barcode-success');
            }, 600);
            
            this.processBarcodeInput(generatedBarcode);
        }
    }

    // Initialize barcode scanner when page loads
    document.addEventListener('DOMContentLoaded', function() {
        new ProductBarcodeScanner();
    });
</script>
@endsection