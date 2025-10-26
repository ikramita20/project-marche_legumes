<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - Marché des Légumes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

    <style>
        :root {
            --primary-color: #2ecc71;
            --secondary-color: #27ae60;
            --light-bg: #f8f9fa;
        }
        
        body {
            background-color: white;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        
        .cart-title {
            color: var(--secondary-color);
            font-weight: 700;
        }
        
        .cart-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .quantity-input {
            width: 50px;
            text-align: center;
        }
        
        .btn-delete {
            background: #ffeaea;
            color: #dc3545;
            border: none;
        }
        
        .btn-delete:hover {
            background: #f8d7da;
        }
        
        .total-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .delivery-info {
            background: #f8f9fa;
            border-left: 3px solid var(--primary-color);
        }
        
        @media (max-width: 768px) {
            .table thead {
                display: none;
            }
            
            .table tbody td {
                display: block;
                text-align: right;
            }
            
            .table tbody td::before {
                content: attr(data-label);
                float: left;
                font-weight: bold;
                color: var(--secondary-color);
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="cart-title mb-4">
            <i class="bi bi-cart3"></i> Votre Panier
        </h1>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(count($cartItems) > 0)
        <div class="cart-table overflow-hidden mb-4">
            <table class="table table-hover mb-0">
                <thead class="table-success">
                    <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $id => $item)
                    <tr>
                        <td data-label="Produit">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="product-img me-3">
                                <span>{{ $item['name'] }}</span>
                            </div>
                        </td>
                        <td data-label="Prix">{{ number_format($item['price'], 2) }} €</td>
                        <td data-label="Quantité">
                            <form action="{{ route('cart.update', $id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown(); this.form.submit()">-</button>
                                    <input type="number" name="quantity" class="form-control quantity-input" 
                                           value="{{ $item['quantity'] }}" min="1" max="10">
                                    <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp(); this.form.submit()">+</button>
                                </div>
                            </form>
                        </td>
                        <td data-label="Total">{{ number_format($item['price'] * $item['quantity'], 2) }} €</td>
                        <td data-label="Actions">
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-delete btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total-card p-4">
            <div class="delivery-info p-3 mb-4">
                <i class="bi bi-truck"></i> 
                <strong>Livraison :</strong> 
                @if($deliveryFee > 0)
                    {{ number_format($deliveryFee, 2) }} € (Gratuite à partir de 30€)
                @else
                    <span class="text-success">Gratuite</span> (Pour les commandes > 30€)
                @endif
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span>Sous-total :</span>
                <span>{{ number_format($subtotal, 2) }} €</span>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span>Frais de livraison :</span>
                <span>{{ number_format($deliveryFee, 2) }} €</span>
            </div>

            <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                <span>Total :</span>
                <span>{{ number_format($total, 2) }} €</span>
            </div>

            <div class="d-grid gap-2">
                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <a href="{{ route('checkout') }}" class="btn btn-success btn-lg">
                        <i class="bi bi-credit-card"></i> Passer la commande
                    </a>
                </form>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Continuer vos achats
                </a>
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 4rem; color: #adb5bd;"></i>
            <h3 class="my-3">Votre panier est vide</h3>
            <p class="text-muted mb-4">Commencez à ajouter des produits frais à votre panier</p>
            <a href="{{ route('home') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Continuer vos achats
            </a>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Soumission automatique quand la quantité change
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                this.form.submit();
            });
        });

        // Confirmation avant suppression
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if(!confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>