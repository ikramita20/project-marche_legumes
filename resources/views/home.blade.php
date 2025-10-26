<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FreshMarket - Fruits & Légumes Frais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preload" href="{{ asset('images/logo.png') }}" as="image">
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">


    <style>
        :root {
            --primary-color: #2ecc71;
            --primary-dark: #27ae60;
            --secondary-color: #f39c12;
            --dark-color: #2c3e50;
            --light-bg: #f8f9fa;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding-top: 80px;
            color: #333;
        }

        .navbar {
            background: white !important;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 50px;
            transition: var(--transition);
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-color) !important;
            padding: 8px 15px !important;
            margin: 0 5px;
            position: relative;
            transition: var(--transition);
        }

        .nav-link:before {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary-color);
            transition: var(--transition);
        }

        .nav-link:hover:before,
        .nav-link.active:before {
            width: 100%;
        }

        .nav-link.active {
            color: var(--primary-color) !important;
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }

        .hero-content {
            max-width: 700px;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-card {
            transition: var(--transition);
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            background: white;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .product-img {
            height: 220px;
            object-fit: cover;
            transition: var(--transition);
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(46, 204, 113, 0.4);
        }

        .section {
            padding: 100px 0;
        }

        .section-title {
            position: relative;
            margin-bottom: 60px;
            font-weight: 700;
            color: var(--dark-color);
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .feature-box {
            padding: 40px 30px;
            border-radius: 12px;
            text-align: center;
            background: white;
            margin-bottom: 30px;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.03);
        }

        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--primary-color);
        }

        .about-img {
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            transition: var(--transition);
        }

        .about-img:hover {
            transform: scale(1.02);
        }

        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin: 15px;
            position: relative;
        }

        .testimonial-card:before {
            content: '"';
            font-size: 80px;
            position: absolute;
            top: 20px;
            left: 20px;
            color: rgba(46, 204, 113, 0.1);
            font-family: Georgia, serif;
            line-height: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            margin-top: 20px;
        }

        .author-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }

        .newsletter {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 60px 0;
            color: white;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }

        .newsletter:before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .newsletter:after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -30px;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .newsletter .form-control {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            height: 50px;
            border-radius: 50px;
            padding-left: 20px;
        }

        .newsletter .form-control::placeholder {
            color: rgba(255,255,255,0.7);
        }

        footer {
            background: var(--dark-color);
            color: white;
            padding: 80px 0 30px;
        }

        .footer-links h5 {
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-links h5:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--primary-color);
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 10px;
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        .copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 30px;
            margin-top: 50px;
        }

        html {
            scroll-behavior: smooth;
        }

        @media (max-width: 768px) {
            .hero-section {
                height: 60vh;
                text-align: center;
            }
            
            .section {
                padding: 60px 0;
            }
            
            .navbar-brand img {
                height: 35px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <img src="{{asset("images/logo.png")}}" alt="FreshMarket">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">Produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Avantages</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Témoignages</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <i class="bi bi-cart3"></i> 
                            <span class="badge bg-primary ms-1">{{ count(session('cart', [])) }}</span>
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->is_admin)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.products.index') }}">
                                    <i class="bi bi-speedometer2"></i> Admin
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link p-0">
                                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> S'inscrire
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section" id="home">
        <div class="container">
            <div class="hero-content">
                <h1 class="display-4 fw-bold mb-4">Des produits frais du marché à votre porte</h1>
                <p class="lead mb-5">Découvrez notre sélection premium de fruits et légumes bio, livrés directement chez vous en 24h maximum.</p>
                <div class="d-flex gap-3">
                    <a href="#products" class="btn btn-primary btn-lg">Acheter maintenant</a>
                    <a href="#about" class="btn btn-outline-light btn-lg">Découvrir</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light" id="products">
        <div class="container">
            <h2 class="text-center section-title">Nos Produits Phares</h2>
            <p class="text-center text-muted mb-5">Découvrez notre sélection de produits frais et bio</p>
            
            <div class="row g-4">
                @foreach($products as $product)
                <div class="col-lg-3 col-md-6">
                    <div class="product-card h-100">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                            class="product-img w-100" 
                            alt="{{ $product->name }}">
                        @endif
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="mb-0">{{ $product->name }}</h5>
                                <span class="badge bg-success">Bio</span>
                            </div>
                            <p class="text-muted small mb-3">{{ Str::limit($product->description, 60) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success fw-bold">{{ number_format($product->price, 2) }} €</span>
                                <form action="{{ route('cart.add', $product) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-cart-plus"></i> Ajouter
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-5">
                <a href="#" class="btn btn-outline-primary">Voir tous les produits</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="features">
        <div class="container">
            <h2 class="text-center section-title">Pourquoi choisir FreshMarket ?</h2>
            <p class="text-center text-muted mb-5">Nous nous engageons à vous offrir le meilleur service</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h4>Livraison Rapide</h4>
                        <p class="mb-0">Livraison en 24h garantie sur toute la région avec suivi en temps réel.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-currency-euro"></i>
                        </div>
                        <h4>Prix Direct Producteur</h4>
                        <p class="mb-0">Suppression des intermédiaires pour des prix justes et compétitifs.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>100% Bio Certifié</h4>
                        <p class="mb-0">Tous nos produits sont certifiés agriculture biologique (label AB).</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h4>Circuit Court</h4>
                        <p class="mb-0">Nous travaillons directement avec les producteurs locaux.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-star"></i>
                        </div>
                        <h4>Qualité Premium</h4>
                        <p class="mb-0">Sélection rigoureuse de produits à maturité optimale.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </div>
                        <h4>Satisfait ou Remboursé</h4>
                        <p class="mb-0">14 jours pour changer d'avis sur vos achats.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section bg-light" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                         alt="À propos de FreshMarket" class="img-fluid about-img">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title text-start">Notre Histoire</h2>
                    <p class="lead">FreshMarket, bien plus qu'une simple épicerie en ligne</p>
                    <p>Fondée en 2023 par des passionnés de produits frais et locaux, FreshMarket est née d'une simple idée : rendre accessible à tous des produits frais, de qualité et respectueux de l'environnement.</p>
                    <p>Nous collaborons directement avec plus de 50 producteurs locaux sélectionnés avec soin pour leur engagement envers une agriculture durable et responsable.</p>
                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-check2-circle text-primary"></i>
                                </div>
                                <h6 class="mb-0">Produits frais</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-check2-circle text-primary"></i>
                                </div>
                                <h6 class="mb-0">Livraison rapide</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-check2-circle text-primary"></i>
                                </div>
                                <h6 class="mb-0">Service client</h6>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-check2-circle text-primary"></i>
                                </div>
                                <h6 class="mb-0">Prix compétitifs</h6>
                            </div>
                        </div>
                    </div>
                    <a href="#" class="btn btn-primary mt-3">En savoir plus</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="testimonials">
        <div class="container">
            <h2 class="text-center section-title">Ce que disent nos clients</h2>
            <p class="text-center text-muted mb-5">Découvrez les témoignages de nos clients satisfaits</p>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card h-100">
                        <div class="mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="mb-4">"Je commande chaque semaine chez FreshMarket et je suis toujours impressionné par la qualité des produits. Les légumes ont un goût incomparable et la livraison est toujours à l'heure."</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Marie D." class="author-img">
                            <div>
                                <h6 class="mb-0">Marie D.</h6>
                                <small>Cliente depuis 2023</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card h-100">
                        <div class="mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="mb-4">"En tant que chef cuisinier, je suis très exigeant sur la qualité des produits. FreshMarket m'a convaincu par leur sélection premium et leur service irréprochable."</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Pierre L." class="author-img">
                            <div>
                                <h6 class="mb-0">Pierre L.</h6>
                                <small>Restaurateur</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card h-100">
                        <div class="mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-half text-warning"></i>
                        </div>
                        <p class="mb-4">"Je recommande FreshMarket à tous mes amis. Leur engagement pour une agriculture responsable et leurs prix justes font toute la différence. Un service de qualité!"</p>
                        <div class="testimonial-author">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Sophie T." class="author-img">
                            <div>
                                <h6 class="mb-0">Sophie T.</h6>
                                <small>Cliente depuis 2024</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="newsletter">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center position-relative">
                        <h3 class="text-white mb-4">Abonnez-vous à notre newsletter</h3>
                        <p class="text-white-50 mb-5">Recevez nos offres exclusives et des conseils nutritionnels directement dans votre boîte mail.</p>
                        <form class="row g-3 justify-content-center">
                            <div class="col-md-8">
                                <input type="email" class="form-control" placeholder="Votre adresse email">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-light w-100">S'abonner</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-links">
                        <a href="#" class="d-block mb-4">
                            <img src="{{asset("images/logo.png")}}" alt="FreshMarket" style="height: 40px;">
                        </a>
                        <p>FreshMarket propose des produits frais et bio directement issus des producteurs locaux pour une alimentation saine et responsable.</p>
                        <div class="social-links mt-4">
                            <a href="#"><i class="bi bi-facebook"></i></a>
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-twitter"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="footer-links">
                        <h5>Navigation</h5>
                        <ul>
                            <li><a href="#home">Accueil</a></li>
                            <li><a href="#products">Produits</a></li>
                            <li><a href="#features">Avantages</a></li>
                            <li><a href="#about">À propos</a></li>
                            <li><a href="#testimonials">Témoignages</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4">
                    <div class="footer-links">
                        <h5>Informations</h5>
                        <ul>
                            <li><a href="#">Conditions générales</a></li>
                            <li><a href="#">Politique de confidentialité</a></li>
                            <li><a href="#">Mentions légales</a></li>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Blog</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4">
                    <div class="footer-links">
                        <h5>Contact</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-geo-alt me-2"></i> 123 Rue de horia, 23000 Beni Mellal
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-telephone me-2"></i> +212 23 45 67 89
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-envelope me-2"></i> contact@freshmarket.com
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-clock me-2"></i> Lun-Sam: 8h-20h
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="copyright text-center">
                <p class="mb-0 small">&copy; 2023 FreshMarket. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', function() {
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>