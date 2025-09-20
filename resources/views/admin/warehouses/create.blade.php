@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Registar no Armazém')

@section('content')

<style>
    /* Fonte geral */
    body, input, textarea, button, label {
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
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a379f, #520ecc);
        box-shadow: 0 6px 12px rgba(82, 14, 204, 0.45);
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        font-weight: 600;
        padding: 0.55rem 1.2rem;
        font-size: 1.1rem;
        border-radius: 0.45rem;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #218838, #1e7e34);
        box-shadow: 0 6px 12px rgba(33, 136, 56, 0.45);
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

    .table thead th {
        background-color: #f8f9fa;
        color: #333;
        font-weight: 600;
        padding: 0.75rem;
        border-bottom: 2px solid #dee2e6;
    }

    .table tbody td {
        padding: 0.5rem;
        vertical-align: middle;
        border-top: 1px solid #e9ecef;
    }

    .form-check-input:checked {
        background-color: #6610f2;
        border-color: #6610f2;
    }

    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }

    .badge-success {
        background-color: #28a745;
        color: white;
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
            <h4 class="card-title">Registar Produto no Armazém</h4>
            <form id="warehouseForm" method="POST" action="{{ route('warehouses.store') }}">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-6 mb-3 form-group">
                        <label for="product_id">Produto <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">Selecione um produto</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6 mb-3 form-group">
                        <label for="quantity">Quantidade <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                               placeholder="Digite a quantidade" min="1" step="0.01" value="{{ old('quantity') }}" required>
                        @error('quantity')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-12 form-group">
                        <label for="expireDate">Data de Validade</label>
                        <input type="date" name="expire_date" id="expireDate" class="form-control @error('expite_date') is-invalid @enderror" 
                                  value="{{ old('note') }}">
                        @error('expite_date')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 col-md-12 form-group">
                        <label for="note">Nota/Observação</label>
                        <textarea name="note" id="note" class="form-control @error('note') is-invalid @enderror" 
                                  rows="4" placeholder="Adicione uma nota ou observação (opcional)">{{ old('note') }}</textarea>
                        @error('note')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6 form-group">
                        <div class="form-check">
                            <input type="checkbox" name="confirmed" id="confirmed" class="form-check-input" value="1" 
                                   {{ old('confirmed') ? 'checked' : '' }}>
                            <label class="form-check-label" for="confirmed">
                                Confirmar entrada imediatamente
                            </label>
                        </div>
                        <small class="text-muted">Se marcado, o item será confirmado automaticamente. Caso contrário, ficará pendente de confirmação.</small>
                        @error('confirmed')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <button type="submit" class="btn btn-success me-2">
                            <i class="fa fa-save"></i> Salvar no Armazém
                        </button>
                        <a href="{{ route('warehouses.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Card com informações adicionais -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Instruções</h5>
            <ul class="list-unstyled">
                <li><i class="fa fa-info-circle text-info me-2"></i> Selecione o produto que deseja adicionar ao armazém</li>
                <li><i class="fa fa-info-circle text-info me-2"></i> Informe a quantidade recebida</li>
                <li><i class="fa fa-info-circle text-info me-2"></i> Adicione uma nota se necessário (opcional)</li>
                <li><i class="fa fa-info-circle text-info me-2"></i> Marque "Confirmar entrada imediatamente" se o produto já foi verificado</li>
                <li><i class="fa fa-warning text-warning me-2"></i> Produtos não confirmados aparecerão como "Pendente" na listagem</li>
            </ul>
        </div>
    </div>
</div>

<script>
    // Validação adicional do formulário
    document.getElementById('warehouseForm').addEventListener('submit', function(e) {
        const productId = document.getElementById('product_id').value;
        const quantity = document.getElementById('quantity').value;
        
        if (!productId) {
            e.preventDefault();
            alert('Por favor, selecione um produto.');
            return false;
        }
        
        if (!quantity || quantity <= 0) {
            e.preventDefault();
            alert('Por favor, informe uma quantidade válida.');
            return false;
        }
        
        return true;
    });

    // Adicionar máscara para quantidade (permitir decimais)
    document.getElementById('quantity').addEventListener('input', function(e) {
        let value = e.target.value;
        // Remover caracteres não numéricos exceto ponto e vírgula
        value = value.replace(/[^0-9.,]/g, '');
        // Substituir vírgula por ponto
        value = value.replace(',', '.');
        // Permitir apenas um ponto decimal
        const parts = value.split('.');
        if (parts.length > 2) {
            value = parts[0] + '.' + parts.slice(1).join('');
        }
        e.target.value = value;
    });
</script>

@endsection