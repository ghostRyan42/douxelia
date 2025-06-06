<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <title>Nouveaux Produits | Douxelia</title>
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
        
        /* En-tête */
        .email-header {
            background: linear-gradient(135deg, rgb(213, 13, 253), rgb(138, 9, 164));
            padding: 25px 30px;
            text-align: center;
            position: relative;
        }
        
        .header-badge {
            background-color: #ffffff;
            color: rgb(213, 13, 253);
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: inline-block;
        }
        
        .logo {
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }
        
        /* Contenu */
        .email-content {
            padding: 40px 30px;
            text-align: center;
        }
        
        h1 {
            color: rgb(213, 13, 253);
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 28px;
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
        
        /* Section produits */
        .products-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 30px 0;
            justify-content: center;
        }
        
        .product-card {
            background-color: #ffffff;
            border: 1px solid #eaeaea;
            border-radius: 12px;
            padding: 20px;
            width: 250px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(213, 13, 253, 0.15);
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
        }
        
        .product-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 16px;
        }
        
        .product-price {
            color: rgb(213, 13, 253);
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .product-badge {
            background-color: #e8f5e8;
            color: #2d7d32;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
            display: inline-block;
        }
        
        /* Boutons */
        .btn-primary {
            display: inline-block;
            background-color: rgb(213, 13, 253);
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            margin: 20px 0;
            transition: all 0.3s ease;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary:hover {
            background-color: rgb(138, 9, 164);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            display: inline-block;
            background-color: transparent;
            color: rgb(213, 13, 253) !important;
            text-decoration: none;
            padding: 10px 20px;
            border: 2px solid rgb(213, 13, 253);
            border-radius: 25px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background-color: rgb(213, 13, 253);
            color: #ffffff !important;
        }
        
        /* Section d'informations */
        .info-section {
            background: linear-gradient(135deg, #f7f9fd, #f0f4ff);
            padding: 25px 30px;
            margin-top: 30px;
            border-radius: 12px;
            border-left: 4px solid rgb(213, 13, 253);
        }
        
        .info-section h3 {
            color: rgb(213, 13, 253);
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .features-list {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .feature {
            text-align: center;
            padding: 10px;
            min-width: 120px;
        }
        
        .feature-icon {
            background-color: rgb(213, 13, 253);
            color: #ffffff;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 20px;
        }
        
        .feature-text {
            font-size: 14px;
            color: #555;
            font-weight: 500;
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
            
            .features-list {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- En-tête -->
        <div class="email-header">
            <div class="header-badge">Nouveautés</div>
            <p class="logo">Douxelia</p>
        </div>
        
        <!-- Contenu principal -->
        <div class="email-content">
            <h1>Découvrez nos Nouveautés</h1>
            <p class="subtitle">Les dernières tendances viennent d'arriver !</p>
            
            <p>Chère {{$customer_name ?? 'cliente'}},</p>
            
            <p>Nous sommes ravis de vous présenter notre toute dernière collection ! Des pièces soigneusement sélectionnées pour sublimer votre style et vous accompagner au quotidien.</p>
            
            <!-- Grille de produits -->
            <div class="products-grid">
                @foreach($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        @if($product['image_url'])
                            <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                        @else
                            Image produit
                        @endif
                    </div>
                    <div class="product-badge">{{ $product['badge'] ?? 'Nouveau' }}</div>
                    <div class="product-name">{{ $product['name'] }}</div>
                    <div class="product-price">€{{ number_format($product['price'], 2) }}</div>
                    <a href="{{ $product['url'] }}" class="btn-secondary">Découvrir</a>
                </div>
                @endforeach
                
                @if(count($products) == 0)
                <p>Aucun nouveau produit disponible pour le moment.</p>
                @endif
            </div>
            
            <a href="{{$shop_url ?? '#'}}" class="btn-primary">Voir toute la collection</a>
            
            <div class="info-section">
                <h3>Pourquoi choisir nos nouveautés ?</h3>
                <div class="features-list">
                    <div class="feature">
                        <div class="feature-icon">✨</div>
                        <div class="feature-text">Qualité Premium</div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">🚚</div>
                        <div class="feature-text">Livraison Rapide</div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon">💎</div>
                        <div class="feature-text">Design Unique</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pied de page -->
        <div class="email-footer">
            <div class="social-links">
                <a href="#" class="social-icon">f</a>
            </div>
            
            <p>© 2025 Douxelia. Tous droits réservés.</p>
            
            <div class="footer-links">
                <a href="#">Politique de confidentialité</a> | 
                <a href="#">Conditions d'utilisation</a> | 
                <a href="#">Centre d'aide</a>
            </div>
            
            <p style="font-size: 12px; margin-top: 15px;">
                Vous recevez cet e-mail car vous êtes abonné(e) à notre newsletter.
                <br><a href="#" style="color: rgb(213, 13, 253);">Se désabonner</a> | 
                <a href="mailto:douxeliaboutique@gmail.com" style="color: rgb(213, 13, 253);">Nous contacter</a>
            </p>
        </div>
    </div>
</body>
</html>