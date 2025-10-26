@extends('layouts.app')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <div>
            <h1 class="admin-title">Commande #{{ $order->id }}</h1>
            <p class="admin-subtitle">Détails de la commande</p>
        </div>
        <div class="order-status-container">
            <span class="status-badge status-{{ str_replace(' ', '-', $order->status) }}">
                {{ ucfirst($order->status) }}
            </span>
            @if($order->status !== 'livrée' && $order->status !== 'annulée')
            <div class="dropdown status-dropdown">
                <button class="btn-status-dropdown" data-bs-toggle="dropdown">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu">
                    @foreach(['en attente', 'en préparation', 'expédiée', 'livrée', 'annulée'] as $status)
                    @if($status !== $order->status)
                    <li>
                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $status }}">
                            <button type="submit" class="dropdown-item status-option">
                                Passer à {{ $status }}
                            </button>
                        </form>
                    </li>
                    @endif
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>

    <div class="order-details-grid">
        <div class="order-section">
            <div class="section-header">
                <i class="fas fa-user-circle"></i>
                <h2>Informations client</h2>
            </div>
            <div class="section-body">
                <div class="customer-info-grid">
                    <div class="info-item">
                        <span class="info-label">Nom</span>
                        <span class="info-value">{{ $order->user->name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $order->user->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Téléphone</span>
                        <span class="info-value">
                            {{ $order->phone ?? 'Non spécifié' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="order-section">
            <div class="section-header">
                <i class="fas fa-shopping-basket"></i>
                <h2>Produits commandés</h2>
            </div>
            <div class="section-body">
                <div class="products-list">
                    @foreach($order->items as $item)
                    <div class="product-item">
                        <div class="product-image">
                            @if($item->product->image)
                            <img src="{{ asset('storage/'.$item->product->image) }}" alt="{{ $item->product->name }}">
                            @else
                            <div class="image-placeholder">
                                <i class="fas fa-carrot"></i>
                            </div>
                            @endif
                        </div>
                        <div class="product-details">
                            <h3>{{ $item->product->name }}</h3>
                            <div class="product-meta">
                                <span class="product-price">{{ number_format($item->price, 2, ',', ' ') }} €</span>
                                <span class="product-quantity">x {{ $item->quantity }}</span>
                            </div>
                        </div>
                        <div class="product-total">
                            {{ number_format($item->price * $item->quantity, 2, ',', ' ') }} €
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="order-summary">
                    <div class="summary-row">
                        <span>Sous-total</span>
                        <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                    </div>
                    <div class="summary-row">
                        <span>Frais de livraison</span>
                        <span>0,00 €</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="order-section">
            <div class="section-header">
                <i class="fas fa-info-circle"></i>
                <h2>Informations complémentaires</h2>
            </div>
            <div class="section-body">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Date de commande</span>
                        <span class="info-value">{{ $order->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Méthode de paiement</span>
                        <span class="info-value">cache</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Adresse de livraison</span>
                        <span class="info-value">
                            {{ $order->shipping_address ?? 'Non spécifiée' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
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
        --warning-color: #f4a261;
        --warning-light: #fef3e6;
        --info-color: #3a86ff;
        --info-light: #ebf3ff;
        --text-color: #2d3748;
        --text-light: #718096;
        --border-color: #e2e8f0;
        --light-bg: #f8fafc;
        --white: #ffffff;
        --radius: 12px;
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
        gap: 1.5rem;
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

    .order-status-container {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .status-badge {
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-block;
        min-width: 120px;
        text-align: center;
    }

    .status-en-attente {
        background-color: var(--warning-light);
        color: var(--warning-color);
    }

    .status-en-préparation {
        background-color: #e0f2fe;
        color: #0ea5e9;
    }

    .status-expédiée {
        background-color: #e0f7fa;
        color: #00bcd4;
    }

    .status-livrée {
        background-color: var(--primary-light);
        color: var(--primary-color);
    }

    .status-annulée {
        background-color: var(--danger-light);
        color: var(--danger-color);
    }

    .btn-status-dropdown {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--light-bg);
        color: var(--text-light);
        border: none;
        cursor: pointer;
        transition: var(--transition);
    }

    .btn-status-dropdown:hover {
        background-color: #e2e8f0;
    }

    .dropdown-menu {
        border: none;
        box-shadow: var(--shadow);
        border-radius: var(--radius);
        padding: 0.5rem;
    }

    .status-option {
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        transition: var(--transition);
    }

    .status-option:hover {
        background-color: var(--light-bg);
    }

    .order-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .order-section {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .section-header {
        display: flex;
        align-items: center;
        padding: 1.25rem 1.5rem;
        background-color: var(--light-bg);
        border-bottom: 1px solid var(--border-color);
        gap: 0.75rem;
    }

    .section-header i {
        font-size: 1.25rem;
        color: var(--primary-color);
    }

    .section-header h2 {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
        color: var(--text-color);
    }

    .section-body {
        padding: 1.5rem;
    }

    .customer-info-grid, .info-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 0.85rem;
        color: var(--text-light);
        margin-bottom: 0.25rem;
    }

    .info-value {
        font-weight: 500;
        color: var(--text-color);
    }

    .products-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .product-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .product-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .product-image {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden; 
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover; 
    display: block;
}

    .image-placeholder {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        background-color: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
    }

    .product-details {
        flex: 1;
    }

    .product-details h3 {
        font-size: 0.95rem;
        font-weight: 500;
        margin: 0 0 0.25rem;
        color: var(--text-color);
    }

    .product-meta {
        display: flex;
        gap: 0.75rem;
        font-size: 0.85rem;
        color: var(--text-light);
    }

    .product-total {
        font-weight: 600;
        color: var(--text-color);
    }

    .order-summary {
        border-top: 1px solid var(--border-color);
        padding-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.95rem;
    }

    .summary-row.total {
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--primary-color);
        margin-top: 0.5rem;
    }

    @media (max-width: 768px) {
        .admin-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .order-status-container {
            width: 100%;
            justify-content: space-between;
        }
        
        .order-details-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush