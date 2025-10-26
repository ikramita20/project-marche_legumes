<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Finaliser la commande - FreshMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    <style>
    :root {
        --primary-color: #2ecc71;
        --primary-dark: #27ae60;
        --secondary-color: #f39c12;
        --dark-color: #2c3e50;
        --light-bg: #f8f9fa;
        --border-color: #e0e0e0;
        --error-color: #e74c3c;
    }

    body {
        font-family: 'Segoe UI', system-ui, sans-serif;
        background-color: white;
        padding: 20px 0;
    }

    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .checkout-header {
        margin-bottom: 2.5rem;
        text-align: center;
    }

    .checkout-header h1 {
        font-size: 2rem;
        color: var(--dark-color);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }

    .checkout-steps {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }

    .step {
        padding: 0.75rem 1.5rem;
        position: relative;
        color: var(--dark-color);
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .step:not(:last-child):after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 1px;
        background: var(--border-color);
    }

    .step span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--light-bg);
        color: var(--dark-color);
        margin-right: 0.5rem;
        font-size: 0.9rem;
    }

    .step.active {
        color: var(--primary-color);
    }

    .step.active span {
        background: var(--primary-color);
        color: white;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 2rem;
    }

    @media (max-width: 992px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }
    }

    .checkout-form-section, .order-summary-section {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 1.5rem;
    }

    .checkout-form-section h2, .order-summary-section h2 {
        font-size: 1.25rem;
        color: var(--dark-color);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--dark-color);
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.2);
        outline: none;
    }

    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%232c3e50' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 2rem;
    }

    .btn-back, .btn-continue {
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-back {
        background: var(--light-bg);
        color: var(--dark-color);
        border: none;
    }

    .btn-back:hover {
        background: #e2e6ea;
    }

    .btn-continue {
        background: var(--primary-color);
        color: white;
        border: none;
    }

    .btn-continue:hover {
        background: var(--primary-dark);
    }

    .order-items {
        margin-bottom: 1.5rem;
    }

    .order-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid var(--border-color);
        gap: 1rem;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 60px;
        height: 60px;
        flex-shrink: 0;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 6px;
    }

    .item-details {
        flex: 1;
    }

    .item-details h3 {
        font-size: 1rem;
        margin: 0 0 0.25rem;
        color: var(--dark-color);
    }

    .item-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.9rem;
        color: var(--dark-color);
    }

    .item-total {
        font-weight: 600;
        color: var(--dark-color);
        min-width: 80px;
        text-align: right;
    }

    .order-totals {
        border-top: 1px solid var(--border-color);
        padding-top: 1rem;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }

    .grand-total {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-top: 1rem;
    }

    .is-invalid {
        border-color: var(--error-color) !important;
    }

    .invalid-feedback {
        color: var(--error-color);
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }

    @media (max-width: 576px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column-reverse;
            gap: 1rem;
        }
        
        .btn-back, .btn-continue {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
</head>
<body>
    
<div class="checkout-container">
    <div class="checkout-header">
        <h1><i class="fas fa-shopping-cart"></i> Finaliser votre commande</h1>
    </div>

    <div class="checkout-grid">
        <div class="checkout-form-section">
            <h2><i class="fas fa-user"></i> Informations personnelles</h2>
            
            <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                @csrf
                
                <div class="form-group">
                    <label for="name">Nom complet *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           value="{{ auth()->user()->name ?? '' }}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="{{ auth()->user()->email ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Téléphone *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" 
                            value="{{ old('phone', auth()->user()->phone ?? '') }}" 
                            pattern="[0-9]{10}" 
                            title="Entrez un numéro de téléphone valide (10 chiffres)"
                            required>
                    </div>
                </div>

                <h2><i class="fas fa-truck"></i> Adresse de livraison</h2>

                <div class="form-group">
                    <label for="address">Adresse *</label>
                    <input type="text" id="address" name="address" class="form-control" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">Ville *</label>
                        <input type="text" id="city" name="city" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="postal_code">Code postal *</label>
                        <input type="text" id="postal_code" name="postal_code" class="form-control" required>
                    </div>
                </div>

             

                <div class="form-group">
                    <label for="notes">Notes de livraison (optionnel)</label>
                    <textarea id="notes" name="notes" class="form-control" rows="3" 
                              placeholder="Instructions spéciales pour la livraison..."></textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('cart.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Retour au panier
                    </a>
                    <button type="submit" class="btn-continue">
                        valider la commande <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="order-summary-section">
            <h2><i class="fas fa-receipt"></i> Votre commande</h2>
            
            <div class="order-items">
                @foreach($cartItems as $item)
                <div class="order-item">
                    <div class="item-image">
                        <img src="{{ asset('storage/'.$item['image']) }}" alt="{{ $item['name'] }}">
                    </div>
                    <div class="item-details">
                        <h3>{{ $item['name'] }}</h3>
                        <div class="item-meta">
                            <span>{{ number_format($item['price'], 2, ',', ' ') }} €</span>
                            <span>x {{ $item['quantity'] }}</span>
                        </div>
                    </div>
                    <div class="item-total">
                        {{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} €
                    </div>
                </div>
                @endforeach
            </div>

            <div class="order-totals">
                <div class="total-row">
                    <span>Sous-total</span>
                    <span>{{ number_format($subtotal, 2, ',', ' ') }} €</span>
                </div>
                <div class="total-row">
                    <span>Livraison</span>
                    <span>{{ number_format($deliveryFee, 2, ',', ' ') }} €</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total</span>
                    <span>{{ number_format($total, 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('checkout-form').addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = this.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
                
                if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Ce champ est obligatoire';
                    field.parentNode.insertBefore(errorDiv, field.nextSibling);
                }
            } else {
                field.classList.remove('is-invalid');
                if (field.nextElementSibling && field.nextElementSibling.classList.contains('invalid-feedback')) {
                    field.nextElementSibling.remove();
                }
            }
        });

        if (!isValid) {
            e.preventDefault();
            const firstInvalid = this.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    document.querySelectorAll('[required]').forEach(field => {
        field.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                if (this.nextElementSibling && this.nextElementSibling.classList.contains('invalid-feedback')) {
                    this.nextElementSibling.remove();
                }
            }
        });
    });
</script>
</body>
</html>