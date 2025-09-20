@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Editar Item do Armazém')

@section('content')
<style>
    /* Card moderno com sombra suave e bordas arredondadas */
    .card {
        border-radius: 1.25rem;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        border: none;
        overflow: hidden;
        background: #fff;
        margin-bottom: 2rem;
    }

    .card-header {
        background: #e9f5ec;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #d1e7d6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Botões com gradiente suave e transição */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-weight: 600;
        padding: 0.5rem 0.9rem;
        font-size: 0.9rem;
        border-radius: 0.6rem;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        border: none;
    }
    .btn-sm {
        font-size: 0.85rem;
        padding: 0.4rem 0.7rem;
    }

    .btn-success {
        background: linear-gradient(135deg, #3ebd4e, #2a8f33);
        color: #fff;
    }
    .btn-success:hover {
        background: linear-gradient(135deg, #34af46, #23792b);
        box-shadow: 0 4px 15px rgba(50, 168, 82, 0.4);
    }

    .btn-warning {
        background: linear-gradient(135deg, #f0a500, #d18e00);
        color: #fff;
    }
    .btn-warning:hover {
        background: linear-gradient(135deg, #d18e00, #b37300);
        box-shadow: 0 4px 15px rgba(240, 165, 0, 0.4);
    }

    .btn-secondary {
        background: #6c757d;
        color: #fff;
    }
    .btn-secondary:hover {
        background: #5a6268;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.5);
    }

    .btn-primary {
        background: linear-gradient(135deg, #6f42c1, #6610f2);
        color: #fff;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a379f, #520ecc);
        box-shadow: 0 4px 15px rgba(102, 16, 242, 0.4);
    }

    /* Título com ícone maior */
    .card-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #207a3d;
        margin-bottom: 1.8rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        user-select: none;
    }

    /* Formulário */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #444;
        display: block;
        margin-bottom: 0.5rem;
    }

    .form-control,
    .form-select {
        border-radius: 0.5rem;
        border: 1.5px solid #ced4da;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        width: 100%;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: #6610f2;
        box-shadow: 0 0 8px rgba(102, 16, 242, 0.25);
    }

    .text-danger {
        font-size: 0.9rem;
        margin-top: 0.3rem;
        color: #dc3545;
    }

    /* Badge de status */
    .badge {
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .badge-success {
        background-color: #28a745;
        color: white;
    }

    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }

    /* Ícones principais */
    .mdi {
        font-size: 1.35rem;
    }

    /* Info box */
    .info-box {
        background: #f8f9fa;
        border-left: 4px solid #6610f2;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .info-box h6 {
        color: #6610f2;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .info-box p {
        margin: 0;
        color: #666;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            gap: 1rem;
        }
        
        .btn-group {
            width: 100%;
        }
        
        .btn-group .btn {
            flex: 1;
        }
    }
</style>

@if($message = Session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@elseif ($message = Session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Editar Item do Armazém</h5>
        <div class="btn-group">
            <a href="{{ route('warehouses.index') }}" class="btn btn-success btn-sm">
                <i class="mdi mdi-arrow-left-bold-circle-outline"></i> Voltar
            </a>
            <a href="{{ route('warehouses.show', $warehouse->id) }}" class="btn btn-warning btn-sm">
                <i class="mdi mdi-eye-outline"></i> Visualizar
            </a>
        </div>
    </div>

    <div class="card-body">
        <h2 class="card-title">
            <i class="mdi mdi-warehouse"></i> Ajustar Item do Armazém
        </h2>

        <!-- Informações do produto atual -->
        <div class="info-box">
            <h6><i class="mdi mdi-information-outline"></i> Informações Atuais</h6>
            <div class="row">
                <div class="col-md-3">
                    <p><strong>Produto:</strong> {{ $warehouse->product->name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Quantidade:</strong> {{ $warehouse->quantity }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Status:</strong> 
                        @if($warehouse->confirmed)
                            <span class="badge badge-success">Confirmado</span>
                        @else
                            <span class="badge badge-warning">Pendente</span>
                        @endif
                    </p>
                </div>
                <div class="col-md-3">
                    <p><strong>Criado em:</strong> {{ date('d/m/Y H:i', strtotime($warehouse->created_at)) }}</p>
                </div>
            </div>
        </div>

        <!-- Formulário de edição -->
        <form method="POST" action="{{ route('warehouses.update', $warehouse->id) }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="product_id" class="form-label">Produto <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">Selecione um produto</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" 
                                    {{ old('product_id', $warehouse->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="quantity" class="form-label">Quantidade <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="quantity" 
                               class="form-control @error('quantity') is-invalid @enderror" 
                               placeholder="Digite a quantidade" min="0.01" step="0.01" 
                               value="{{ old('quantity', $warehouse->quantity) }}" required>
                        @error('quantity')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="note" class="form-label">Nota/Observação</label>
                        <textarea name="note" id="note" class="form-control @error('note') is-invalid @enderror" 
                                  rows="4" placeholder="Adicione uma nota ou observação (opcional)">{{ old('note', $warehouse->note) }}</textarea>
                        @error('note')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="confirmed" id="confirmed" class="form-check-input" value="1" 
                                   {{ old('confirmed', $warehouse->confirmed) ? 'checked' : '' }}>
                            <label class="form-check-label" for="confirmed">
                                Item confirmado
                            </label>
                        </div>
                        <small class="text-muted">Marque para confirmar a entrada do item no armazém</small>
                        @error('confirmed')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="mdi mdi-content-save"></i> Salvar Alterações
                    </button>
                    <a href="{{ route('warehouses.index') }}" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Card com histórico de alterações (opcional) -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Histórico de Alterações</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Ação</th>
                        <th>Usuário</th>
                        <th>Detalhes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ date('d/m/Y H:i', strtotime($warehouse->created_at)) }}</td>
                        <td><span class="badge badge-success">Criado</span></td>
                        <td>{{ $warehouse->user->name ?? 'Sistema' }}</td>
                        <td>Item adicionado ao armazém</td>
                    </tr>
                    @if($warehouse->updated_at != $warehouse->created_at)
                    <tr>
                        <td>{{ date('d/m/Y H:i', strtotime($warehouse->updated_at)) }}</td>
                        <td><span class="badge badge-warning">Atualizado</span></td>
                        <td>{{ auth()->user()->name ?? 'Sistema' }}</td>
                        <td>Última atualização</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Validação do formulário
    document.querySelector('form').addEventListener('submit', function(e) {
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

    // Máscara para quantidade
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

    // Confirmação antes de salvar
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!confirm('Tem certeza que deseja salvar as alterações?')) {
            e.preventDefault();
        }
    });
</script>

@endsection