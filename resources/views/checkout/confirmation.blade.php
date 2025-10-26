<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation | FreshMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

    <style>
    :root {
        --primary: #10B981;
        --primary-light: #D1FAE5;
        --primary-dark: #059669;
        --dark: #111827;
        --light: #F9FAFB;
        --gray: #6B7280;
        --border: #E5E7EB;
        --success: #10B981;
        --warning: #F59E0B;
        --error: #EF4444;
    }

    body {
        font-family: 'Manrope', sans-serif;
        background-color: white;
        color: var(--dark);
        line-height: 1.6;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .confirmation-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        flex: 1;
    }

    .confirmation-header {
        text-align: center;
        padding: 60px 40px;
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .confirmation-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 8px;
        background: linear-gradient(90deg, var(--primary), #3B82F6);
    }

    .confirmation-icon {
        width: 100px;
        height: 100px;
        background: var(--primary-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        position: relative;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
        70% { box-shadow: 0 0 0 20px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .confirmation-icon i {
        font-size: 48px;
        color: var(--primary);
    }

    .confirmation-header h1 {
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 20px;
        background: linear-gradient(90deg, var(--primary), #3B82F6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .confirmation-header p {
        font-size: 20px;
        color: var(--gray);
        max-width: 700px;
        margin: 0 auto 30px;
    }

    .order-number {
        display: inline-block;
        padding: 12px 24px;
        background: var(--light);
        border-radius: 50px;
        font-size: 18px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 20px;
        border: 1px solid var(--border);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 16px;
        margin-top: 10px;
    }

    .status-pending {
        background-color: #FFFBEB;
        color: var(--warning);
        border: 1px solid #FCD34D;
    }

    .status-badge i {
        margin-right: 8px;
    }

    .confirmation-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 30px;
        margin-bottom: 60px;
    }

    .summary-card {
        grid-column: span 4;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid var(--border);
    }

    .products-card {
        grid-column: span 8;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid var(--border);
    }

    .shipping-card {
        grid-column: span 6;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid var(--border);
    }

    .timeline-card {
        grid-column: span 6;
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid var(--border);
    }

    @media (max-width: 1200px) {
        .summary-card,
        .products-card,
        .shipping-card,
        .timeline-card {
            grid-column: span 12;
        }
    }

    .card-header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .card-header i {
        font-size: 28px;
        color: var(--primary);
        margin-right: 16px;
    }

    .card-header h2 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        color: var(--dark);
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid var(--border);
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: var(--gray);
        font-weight: 500;
    }

    .detail-value {
        font-weight: 600;
        text-align: right;
    }

    .detail-value.total {
        color: var(--primary);
        font-size: 18px;
    }

    .product-card {
        display: flex;
        padding: 24px 0;
        border-bottom: 1px solid var(--border);
    }

    .product-card:last-child {
        border-bottom: none;
    }

    .product-image {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        overflow: hidden;
        flex-shrink: 0;
        margin-right: 24px;
        border: 1px solid var(--border);
        background: var(--light);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .product-name {
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--dark);
    }

    .product-meta {
        display: flex;
        font-size: 15px;
        color: var(--gray);
        margin-bottom: 8px;
        gap: 16px;
    }

    .product-price {
        font-weight: 600;
        color: var(--dark);
    }

    .product-total {
        font-weight: 700;
        min-width: 100px;
        text-align: right;
        display: flex;
        align-items: center;
    }

    /* Summary Section */
    .summary-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .summary-row.total {
        font-weight: 700;
        font-size: 20px;
        margin-top: 20px;
        color: var(--primary);
    }

    .shipping-info p {
        margin-bottom: 12px;
    }

    .shipping-info strong {
        font-weight: 600;
        color: var(--dark);
    }

    .shipping-address {
        background: var(--light);
        padding: 20px;
        border-radius: 12px;
        margin-top: 20px;
        border: 1px solid var(--border);
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--border);
    }

    .timeline-item {
        position: relative;
        padding-bottom: 30px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -30px;
        top: 0;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: white;
        border: 4px solid var(--primary);
    }

    .timeline-item.active .timeline-dot {
        background: var(--primary);
    }

    .timeline-item.pending .timeline-dot {
        border-color: var(--warning);
    }

    .timeline-item.future .timeline-dot {
        border-color: var(--border);
    }

    .timeline-date {
        font-size: 14px;
        color: var(--gray);
        margin-bottom: 5px;
    }

    .timeline-title {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .timeline-desc {
        color: var(--gray);
        font-size: 15px;
    }

    /* Buttons */
    .confirmation-actions {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 60px;
        flex-wrap: wrap;
    }

    .btn {
        padding: 16px 32px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn i {
        margin-right: 10px;
    }

    .btn-primary {
        background-color: var(--primary);
        border: none;
        color: white;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-primary:hover {
        background-color: var(--primary-dark);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    }

    .btn-outline {
        background-color: white;
        border: 1px solid var(--border);
        color: var(--dark);
    }

    .btn-outline:hover {
        background-color: var(--light);
        border-color: var(--gray);
        transform: translateY(-3px);
    }

    @media (max-width: 768px) {
        .confirmation-header {
            padding: 40px 20px;
        }
        
        .confirmation-header h1 {
            font-size: 28px;
        }
        
        .confirmation-header p {
            font-size: 16px;
        }
        
        .confirmation-icon {
            width: 80px;
            height: 80px;
        }
        
        .confirmation-icon i {
            font-size: 36px;
        }
        
        .card-header h2 {
            font-size: 20px;
        }
        
        .product-card {
            flex-direction: column;
        }
        
        .product-image {
            margin-bottom: 16px;
            margin-right: 0;
        }
        
        .product-total {
            text-align: left;
            margin-top: 10px;
            justify-content: flex-start;
        }
        
        .confirmation-actions {
            flex-direction: column;
        }
        
        .confirmation-actions .btn {
            width: 100%;
        }
    }
    </style>
</head>
<body>
    
<div class="confirmation-container">
    <div class="confirmation-header">
        <div class="confirmation-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Commande confirmée !</h1>
        <p>Merci pour votre confiance. Votre commande a été enregistrée et sera préparée dans les plus brefs délais.</p>
        <div class="order-number">Référence #{{ $order->id }}</div>
        <div class="status-badge status-pending">
            <i class="fas fa-clock"></i> {{ ucfirst($order->status) }}
        </div>
    </div>

    <div class="confirmation-grid">
        <div class="summary-card">
            <div class="card-header">
                <i class="fas fa-receipt"></i>
                <h2>Récapitulatif</h2>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date de commande</span>
                <span class="detail-value">{{ $order->created_at->format('d/m/Y à H:i') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Méthode de paiement</span>
                <span class="detail-value">Paiement à la livraison</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Mode de livraison</span>
                <span class="detail-value">Livraison standard</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date estimée</span>
                <span class="detail-value">{{ now()->addDays(3)->format('d/m/Y') }}</span>
            </div>
            <div class="detail-row total">
                <span class="detail-label">Total</span>
                <span class="detail-value">{{ number_format($order->total, 2, ',', ' ') }} €</span>
            </div>
        </div>

        <div class="products-card">
            <div class="card-header">
                <i class="fas fa-shopping-basket"></i>
                <h2>Vos produits</h2>
            </div>
            
            <div class="ordered-products">
                @foreach($cartItems as $item)
                <div class="product-card">
                    <div class="product-image">
                        <img src="{{ asset('storage/'.$item['image']) }}" alt="{{ $item['name'] }}">
                    </div>
                    <div class="product-info">
                        <div class="product-name">{{ $item['name'] }}</div>
                        <div class="product-meta">
                            <span class="product-price">{{ number_format($item['price'], 2, ',', ' ') }} €</span>
                            <span>Quantité : {{ $item['quantity'] }}</span>
                        </div>
                    </div>
                    <div class="product-total">
                        {{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} €
                    </div>
                </div>
                @endforeach
            </div>

            <div class="summary-section">
                <div class="summary-row">
                    <span>Sous-total</span>
                    <span>{{ number_format($subtotal, 2, ',', ' ') }} €</span>
                </div>
                <div class="summary-row">
                    <span>Livraison</span>
                    <span>{{ number_format($order->total - $subtotal, 2, ',', ' ') }} €</span>
                </div>
                <div class="summary-row total">
                    <span>Total TTC</span>
                    <span>{{ number_format($order->total, 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>

        <div class="shipping-card">
            <div class="card-header">
                <i class="fas fa-truck"></i>
                <h2>Livraison</h2>
            </div>
            
            <div class="shipping-info">
                <p><strong>Nom :</strong> {{ $customerInfo['name'] }}</p>
                <p><strong>Email :</strong> {{ $customerInfo['email'] }}</p>
                <p><strong>Téléphone :</strong> {{ $customerInfo['phone'] }}</p>
                
                <div class="shipping-address">
                    <strong>Adresse de livraison :</strong><br>
                    {{ $order->shipping_address }}<br>
                    {{ $order->shipping_postal_code }} {{ $order->shipping_city }}
                </div>
            </div>
        </div>

        <div class="timeline-card">
            <div class="card-header">
                <i class="fas fa-map-marked-alt"></i>
                <h2>Suivi de commande</h2>
            </div>
            
            <div class="timeline">
                <div class="timeline-item active">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">Aujourd'hui, {{ now()->format('H:i') }}</div>
                    <div class="timeline-title">Commande confirmée</div>
                    <div class="timeline-desc">Votre paiement a été validé</div>
                </div>
                <div class="timeline-item pending">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">Demain matin</div>
                    <div class="timeline-title">En préparation</div>
                    <div class="timeline-desc">Nos équipes préparent votre commande</div>
                </div>
                <div class="timeline-item future">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">{{ now()->addDays(1)->format('d/m/Y') }}</div>
                    <div class="timeline-title">Expédiée</div>
                    <div class="timeline-desc">Votre colis est en route</div>
                </div>
                <div class="timeline-item future">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">{{ now()->addDays(3)->format('d/m/Y') }}</div>
                    <div class="timeline-title">Livrée</div>
                    <div class="timeline-desc">Votre commande sera livrée</div>
                </div>
            </div>
        </div>
    </div>

    <div class="confirmation-actions">
        <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="fas fa-home"></i> Retour à l'accueil
        </a>
        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline">
            <i class="fas fa-file-alt"></i> Voir ma commande
        </a>
    </div>

   
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
