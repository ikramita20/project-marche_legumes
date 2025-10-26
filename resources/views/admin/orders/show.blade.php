<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Détails de commande - FreshMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

    <style>
        :root {
            --primary-color: #2ecc71;
            --primary-dark: #27ae60;
            --secondary-color: #f39c12;
            --dark-color: #2c3e50;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: white;
            padding-top: 20px;
            color: var(--dark-color);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .card-header {
            background-color: white !important;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            border-radius: 12px 12px 0 0 !important;
        }

        .product-image {
            height: 200px;
            object-fit: cover;
            border-radius: 12px 12px 0 0;
        }

        .badge {
            font-weight: 500;
            padding: 0.5em 1em;
        }

        .bg-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .bg-success {
            background-color: var(--primary-dark) !important;
        }

        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .status-badge {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        @media (max-width: 768px) {
            .product-image {
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold section-title">Commande #{{ $order->id }}</h1>
            <span class="badge status-badge bg-{{ $order->status_color }}">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header py-3">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-circle me-2"></i>Informations client
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="bi bi-person-fill text-primary"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-bold">{{ $order->user->name }}</p>
                                <small class="text-muted">Nom du client</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="bi bi-envelope-fill text-primary"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-bold">{{ $order->user->email }}</p>
                                <small class="text-muted">Adresse email</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h5 class="card-title mb-0">
                    <i class="bi bi-basket3 me-2"></i>Produits commandés
                </h5>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach($order->items as $item)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" 
                                 class="card-img-top product-image" 
                                 alt="{{ $item->product->name }}">
                            @endif
                            <div class="card-body">
                                <h6 class="card-title fw-bold mb-3">{{ $item->product->name }}</h6>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Quantité :</span>
                                    <span class="badge bg-primary rounded-pill">{{ $item->quantity }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Prix unitaire :</span>
                                    <span class="fw-bold">{{ number_format($item->price, 2) }} €</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Total :</span>
                                    <span class="h5 text-success mb-0">{{ number_format($item->price * $item->quantity, 2) }} €</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>