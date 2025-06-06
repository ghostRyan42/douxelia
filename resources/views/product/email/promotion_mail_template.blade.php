<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <title>Promotions Exceptionnelles | Douxelia</title>
    <style>
        /* Styles de base */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }
        
        /* Conteneur principal */
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        /* En-tête avec animation */
        .email-header {
            background: linear-gradient(135deg, #ff6b35, #ff8e53, rgb(213, 13, 253));
            padding: 25px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header-animation {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 25%, transparent 25%, transparent 75%, rgba(255,255,255,0.1) 75%);
            background-size: 30px 30px;
            animation: move 2s linear infinite;
        }
        
        @keyframes move {
            0% { background-position: 0 0; }
            100% { background-position: 30px 30px; }
        }
        
        .promo-badge {
            background-color: #ff4444;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: inline-block;
            position: relative;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(255, 68, 68, 0.3);
        }
        
        .logo {
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            position: relative;
            z-index: 2;
        }
        
        /* Contenu */
        .email-content {
            padding: 40px 30px;
            text-align: center;
        }
        
        h1 {
            color: #ff4444;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 32px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .countdown-banner {
            background: linear-gradient(135deg, #ff4444, #ff6b35);
            color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
        }
        
        .countdown-text {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .countdown-timer {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }
        
        .time-unit {
            background-color: rgba(255,255,255,0.2);
            padding: 10px 15px;
            border-radius: 8px;
            text-align: center;
            min-width: 60px;
        }
        
        .time-number {
            font-size: 24px;
            font-weight: 700;
            display: block;
        }
        
        .time-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .subtitle {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
            font-weight: 300;
        }
        
        p {
            margin-bottom: 25px;
            color: #555;
            font-size: 16px;
        }
        
        /* Section produits en promotion */
        .products-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 30px 0;
            justify-content: center;
        }
        
        .product-card {
            background-color: #ffffff;
            border: 2px solid #ff4444;
            border-radius: 15px;
            padding: 20px;
            width: 250px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(255, 68, 68, 0.25);
        }
        
        .product-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,68,68,0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s;
            opacity: 0;
        }
        
        .product-card:hover::before {
            animation: shine 0.6s ease-in-out;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); opacity: 0; }
        }
        
        .product-image {
            width: 100%;
            height: 180px;
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 14px;
            position: relative;
            z-index: 1;
        }
        
        .discount-tag {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ff4444;
            color: #ffffff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            z-index: 2;
        }
        
        .product-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 16px;
            position: relative;
            z-index: 1;
        }
        
        .price-container {
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        
        .old-price {
            color: #999;
            text-decoration: line-through;
            font-size: 14px;
            margin-right: 8px;
        }
        
        .new-price {
            color: #ff4444;
            font-weight: 700;
            font-size: 20px;
        }
        
        .savings {
            color: #28a745;
            font-size: 12px;
            font-weight: 600;
            display: block;
            margin-top: 5px;
        }
        
        /* Boutons */
        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #ff4444, #ff6b35);
            color: #ffffff !important;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            margin: 25px 0;
            transition: all 0.3s ease;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 25px rgba(255, 68, 68, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 68, 68, 0.4);
        }
        
        .btn-secondary {
            display: inline-block;
            background-color: transparent;
            color: #ff4444 !important;
            text-decoration: none;
            padding: 8px 20px;
            border: 2px solid #ff4444;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .btn-secondary:hover {
            background-color: #ff4444;
            color: #ffffff !important;
        }
        
        /* Section d'informations */
        .promo-section {
            background: linear-gradient(135deg, #fff5f5, #ffe8e8);
            padding: 30px;
            margin-top: 30px;
            border-radius: 15px;
            border: 2px solid #ff4444;
            position: relative;
        }
        
        .promo-section::before {
            content: '🔥';
            position: absolute;
            top: -15px;
            left: 30px;
            background-color: #ff4444;
            color: #ffffff;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        
        .promo-section h3 {
            color: #ff4444;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 20px;
            font-weight: 700;
        }
        
        .promo-code {
            background-color: #ff4444;
            color: #ffffff;
            padding: 15px 25px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 2px;
            text-align: center;
            margin: 20px 0;
            border: 2px dashed #ffffff;
        }
        
        /* Pied de page */
        .email-footer {
            background-color: #f5f5f7;
            padding: 25px 30px;
            text-align: center;
            color: #777;
            font-size: 13px;
            border-top: 1px solid #eaeaea;
        }
        
        .social-links {
            margin: 15px 0;
        }
        
        .social-icon {
            display: inline-block;
            margin: 0 8px;
            width: 32px;
            height: 32px;
            background-color: rgb(213, 13, 253);
            border-radius: 50%;
            text-align: center;
            line-height: 32px;
            color: #ffffff;
            text-decoration: none;
            transition: transform 0.3s ease;
        }
        
        .social-icon:hover {
            transform: scale(1.1);
        }
        
        .footer-links {
            margin-top: 15px;
        }
        
        .footer-links a {
            color: rgb(213, 13, 253);
            text-decoration: none;
            margin: 0 8px;
        }
        
        /* Styles responsifs */
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
                border-radius: 0;
            }
            
            .email-content, .email-header, .email-footer {
                padding: 20px 15px;
            }
            
            .products-grid {
                flex-direction: column;
                align-items: center;
            }
            
            .product-card {
                width: 100%;
                max-width: 280px;
            }
            
            .countdown-timer {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .time-unit {
                min-width: 45px;
                padding: 8px 10px;
            }
            
            .time-number {
                font-size: 18px;
            }
            
            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- En-tête -->
        <div class="email-header">
            <div class="header-animation"></div>
            <div class="promo-badge">🔥 Promotion Limitée</div>
            <p class="logo">Douxelia</p>
        </div>
        
        <!-- Contenu principal -->
        <div class="email-content">
            <h1>Ventes Flash</h1>
            <p class="subtitle">Jusqu'à -{{ $reduction_percent }} sur une sélection de produits !</p>
            
            <!-- Bannière compte à rebours -->
            <div class="countdown-banner">
                <div class="countdown-text">⏰ Offre limitée - Dépêchez-vous !</div>
                <div class="countdown-timer">
                    <div class="time-unit">
                        <span class="time-number">{{$days ?? '02'}}</span>
                        <span class="time-label">Jours</span>
                    </div>
                    <div class="time-unit">
                        <span class="time-number">{{$hours ?? '14'}}</span>
                        <span class="time-label">Heures</span>
                    </div>
                    <div class="time-unit">
                        <span class="time-number">{{$minutes ?? '32'}}</span>
                        <span class="time-label">Minutes</span>
                    </div>
                </div>
            </div>
            
            <p>Cher(e) {{$customer_name ?? 'client(e)'}},</p>
            
            <p>Ne manquez pas nos <strong>promotions exceptionnelles</strong> ! Des réductions incroyables sur vos produits préférés, mais attention, les stocks sont limités !</p>
            
            <!-- Grille de produits en promotion -->
            <div class="products-grid">
                @foreach($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        <div class="discount-tag">-{{ $product['discount_percentage'] }}%</div>
                        @if($product['image_url'])
                            <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                        @else
                            Image produit
                        @endif
                    </div>
                    <div class="product-name">{{ $product['name'] }}</div>
                    <div class="price-container">
                        <span class="old-price">{{ number_format($product['old_price'], 2) }} fcfa</span>
                        <span class="new-price">{{ number_format($product['new_price'], 2) }} fcfa</span>
                        <span class="savings">Vous économisez €{{ number_format($product['savings'], 2) }}</span>
                    </div>
                    <a href="{{ $product['url'] }}" class="btn-secondary">Profiter de l'offre</a>
                </div>
                @endforeach
                
                @if(count($products) == 0)
                <p>Aucune promotion disponible pour le moment.</p>
                @endif
            </div>
            
            <a href="{{$shop_url ?? '#'}}" class="btn