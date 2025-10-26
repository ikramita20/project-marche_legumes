@extends('layouts.app')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <div>
            <h1 class="admin-title">Gestion des Commandes</h1>
            <p class="admin-subtitle">Suivi et gestion des commandes clients</p>
        </div>
        <div class="admin-actions">
            <div class="status-filters">
                <span class="filter-label">Filtrer :</span>
                <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" class="status-filter {{ !request()->has('status') ? 'active' : '' }}">Toutes</a>
                @foreach(['en attente', 'en préparation', 'expédiée', 'livrée', 'annulée'] as $filter)
                <a href="{{ request()->fullUrlWithQuery(['status' => $filter]) }}" class="status-filter {{ request('status') === $filter ? 'active' : '' }}">{{ ucfirst($filter) }}</a>
                @endforeach
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="admin-card">
        @if($orders->isEmpty())
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>Aucune commande trouvée</h3>
                <p>Vous n'avez aucune commande correspondant à vos critères</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Commande #</th>
                            <th>Client</th>
                            <th class="text-center">Articles</th>
                            <th class="text-right">Total</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td class="order-id">
                                <strong>#{{ $order->id }}</strong>
                            </td>
                            <td class="order-customer">
                                <div class="customer-info">
                                    <div class="customer-name">{{ $order->user->name }}</div>
                                    <div class="customer-email">{{ $order->user->email }}</div>
                                </div>
                            </td>
                            <td class="order-items text-center">
                                {{ $order->items->sum('quantity') }}
                            </td>
                            <td class="order-total text-right">
                                {{ number_format($order->total, 2, ',', ' ') }} €
                            </td>
                            <td class="order-date text-center">
                                {{ $order->created_at->format('d/m/Y') }}<br>
                                <small>{{ $order->created_at->format('H:i') }}</small>
                            </td>
                            <td class="order-status text-center">
                                <span class="status-badge status-{{ str_replace(' ', '-', $order->status) }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="order-actions">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.orders.details', $order) }}" class="btn-action btn-view" title="Voir les détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($order->status !== 'livrée' && $order->status !== 'annulée')
                                    <div class="dropdown status-dropdown">
                                        <button class="btn-action btn-status" title="Changer le statut" data-bs-toggle="dropdown">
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
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-info">
                    Affichage de <strong>{{ $orders->firstItem() }}</strong> à <strong>{{ $orders->lastItem() }}</strong> sur <strong>{{ $orders->total() }}</strong> commandes
                </div>
                <div class="table-pagination">
                    {{ $orders->links() }}
                </div>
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
        --warning-color: #f4a261;
        --warning-light: #fef3e6;
        --info-color: #3a86ff;
        --info-light: #ebf3ff;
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
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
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

    .admin-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .status-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .filter-label {
        font-size: 0.9rem;
        color: var(--text-light);
        margin-right: 0.5rem;
    }

    .status-filter {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        background-color: var(--light-bg);
        color: var(--text-light);
        text-decoration: none;
        transition: var(--transition);
    }

    .status-filter:hover, .status-filter.active {
        background-color: var(--primary-color);
        color: white;
    }

    .alert-success {
        background-color: var(--primary-light);
        color: var(--primary-color);
        border-left: 4px solid var(--primary-color);
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success i {
        font-size: 1.25rem;
    }

    .admin-card {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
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
        margin-bottom: 0;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table thead {
        background-color: var(--light-bg);
    }

    .orders-table th {
        padding: 1rem 1.5rem;
        font-weight: 600;
        color: var(--text-color);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .orders-table td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
    }

    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    .orders-table tbody tr:hover {
        background-color: var(--light-bg);
    }

    .order-id {
        font-weight: 600;
        color: var(--text-color);
    }

    .customer-info {
        display: flex;
        flex-direction: column;
    }

    .customer-name {
        font-weight: 500;
        color: var(--text-color);
    }

    .customer-email {
        font-size: 0.85rem;
        color: var(--text-light);
    }

    .order-items {
        font-weight: 600;
        color: var(--text-color);
    }

    .order-total {
        font-weight: 700;
        color: var(--text-color);
    }

    .order-date {
        font-size: 0.95rem;
    }

    .order-date small {
        font-size: 0.8rem;
        color: var(--text-light);
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
        min-width: 100px;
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

    .btn-view {
        background-color: var(--info-light);
        color: var(--info-color);
    }

    .btn-view:hover {
        background-color: #dbeafe;
    }

    .btn-status {
        background-color: #f3f4f6;
        color: var(--text-light);
    }

    .btn-status:hover {
        background-color: #e5e7eb;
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

    @media (max-width: 992px) {
        .admin-header {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }
        
        .status-filters {
            overflow-x: auto;
            padding-bottom: 0.5rem;
            flex-wrap: nowrap;
        }
        
        .orders-table {
            display: block;
            overflow-x: auto;
        }
    }

    @media (max-width: 768px) {
        .orders-table th, .orders-table td {
            padding: 0.75rem;
        }
        
        .status-badge {
            min-width: auto;
            padding: 0.35rem 0.75rem;
        }
    }
</style>
@endpush
