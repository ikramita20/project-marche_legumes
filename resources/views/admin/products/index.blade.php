@extends('layouts.app')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <div>
            <h1 class="admin-title">Gestion des Produits</h1>
            <p class="admin-subtitle">Liste complète des produits disponibles</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-create">
            <i class="fas fa-plus-circle"></i> Nouveau Produit
        </a>
    </div>
    
    <div class="admin-card">
        @if($products->isEmpty())
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>Aucun produit enregistré</h3>
                <p>Commencez par ajouter votre premier produit</p>
                <a href="{{ route('admin.products.create') }}" class="btn-create">
                    <i class="fas fa-plus-circle"></i> Ajouter un produit
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="products-table">
                    <thead>
                        <tr>
                            <th class="text-left">Nom</th>
                            <th class="text-center">Catégorie</th>
                            <th class="text-center">Prix</th>
                            <th class="text-center">Stock</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td class="product-name">
                                <div class="product-info">
                                    @if($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="product-image">
                                    @else
                                    <div class="product-image-placeholder">
                                        <i class="fas fa-carrot"></i>
                                    </div>
                                    @endif
                                    <span>{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="product-category text-center">
                                <span class="category-badge">{{ $product->category ?? 'Non classé' }}</span>
                            </td>
                            <td class="product-price text-center">{{ number_format($product->price, 2, ',', ' ') }} €</td>
                            <td class="product-stock text-center">
                                <span class="stock-badge {{ $product->stock > 0 ? 'in-stock' : 'out-of-stock' }}">
                                    {{ $product->stock > 0 ? 'En stock' : 'Rupture' }}
                                </span>
                            </td>
                            <td class="product-actions">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-action btn-edit" title="Modifier">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    :root {
        --primary-color: #2c8a4a;
        --primary-light: #e6f3eb;
        --secondary-color: #3aa76d;
        --accent-color: #ff7b00;
        --danger-color: #e63946;
        --danger-light: #fce8ea;
        --text-color: #2d3748;
        --text-light: #718096;
        --border-color: #e2e8f0;
        --light-bg: #f8fafc;
        --white: #ffffff;
        --radius: 10px;
        --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .admin-container {
        font-family: 'Poppins', sans-serif;
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .admin-title {
        font-weight: 600;
        font-size: 1.75rem;
        color: var(--text-color);
        margin: 0;
        line-height: 1.3;
    }

    .admin-subtitle {
        color: var(--text-light);
        font-size: 0.95rem;
        margin: 0.25rem 0 0;
    }

    .admin-card {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .btn-create {
        background-color: var(--primary-color);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
        gap: 0.5rem;
    }

    .btn-create:hover {
        background-color: var(--secondary-color);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(44, 138, 74, 0.2);
    }

    .empty-state {
        padding: 3rem 2rem;
        text-align: center;
        color: var(--text-light);
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--border-color);
        margin-bottom: 1.5rem;
    }

    .empty-state h3 {
        font-weight: 600;
        color: var(--text-color);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        margin-bottom: 1.5rem;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .products-table thead {
        background-color: var(--light-bg);
    }

    .products-table th {
        padding: 1rem 1.5rem;
        font-weight: 600;
        color: var(--text-color);
        text-align: left;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .products-table td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
    }

    .products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .products-table tbody tr:hover {
        background-color: var(--light-bg);
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
    }

    .product-image-placeholder {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        background-color: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
    }

    .product-name {
        font-weight: 500;
        color: var(--text-color);
    }

    .category-badge {
        background-color: var(--primary-light);
        color: var(--primary-color);
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .product-price {
        font-weight: 600;
        color: var(--text-color);
    }

    .stock-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .stock-badge.in-stock {
        background-color: #e6f3eb;
        color: var(--primary-color);
    }

    .stock-badge.out-of-stock {
        background-color: var(--danger-light);
        color: var(--danger-color);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        cursor: pointer;
        border: none;
    }

    .btn-edit {
        background-color: #f0f9ff;
        color: #3b82f6;
    }

    .btn-edit:hover {
        background-color: #e0f2fe;
    }

    .btn-delete {
        background-color: var(--danger-light);
        color: var(--danger-color);
    }

    .btn-delete:hover {
        background-color: #fee2e2;
    }

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-top: 1px solid var(--border-color);
        flex-wrap: wrap;
        gap: 1rem;
    }

    .table-info {
        color: var(--text-light);
        font-size: 0.9rem;
    }

    .table-pagination {
        display: flex;
        gap: 0.5rem;
    }

    .table-pagination .pagination {
        margin: 0;
    }

    .table-pagination .page-item.active .page-link {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .table-pagination .page-link {
        color: var(--primary-color);
        border-radius: 6px;
        padding: 0.5rem 0.75rem;
    }

    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .products-table thead {
            display: none;
        }
        
        .products-table tr {
            display: block;
            margin-bottom: 1rem;
            border-radius: var(--radius);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .products-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .products-table td:before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--text-light);
            margin-right: 1rem;
            flex: 1;
        }
        
        .products-table td .product-info,
        .products-table td .action-buttons {
            flex: 2;
            justify-content: flex-end;
        }
        
        .table-footer {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
@endpush
