<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions Exceptionnelles | Douxelia</title>
    <style type="text/css">
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            font-family: 'Poppins', Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #ff6b35, #ff8e53, #d50dfd);
        }

        .gradient-red {
            background: linear-gradient(135deg, #ff4444, #ff6b35);
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #ff4444, #ff6b35);
            color: #fff !important;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 68, 68, 0.3);
        }

        .product-card {
            border: 1px solid #ffebee;
            border-radius: 12px;
            background-color: #ffffff;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .discount-badge {
            background: #ff4444;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            position: absolute;
            top: -10px;
            left: 20px;
            z-index: 2;
        }

        .product-image {
            display: block;
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 0 auto;
            transition: transform 0.3s ease;
        }

        .product-image:hover {
            transform: scale(1.03);
        }

        .old-price {
            font-size: 14px;
            color: #999;
            text-decoration: line-through;
        }

        .new-price {
            font-size: 20px;
            color: #ff4444;
            font-weight: 700;
        }

        .savings {
            color: #28a745;
            font-size: 12px;
        }

        .btn-product {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 25px;
            border: 2px solid #ff4444;
            color: #ff4444;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-product:hover {
            background: #ff4444;
            color: #fff !important;
        }

        .promo-code {
            background: #ff4444;
            color: #fff;
            padding: 15px 25px;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 2px;
            border-radius: 8px;
            border: 2px dashed #fff;
            margin: 10px 0;
            display: inline-block;
        }

        .countdown-box {
            background: linear-gradient(135deg, #ff4444, #ff6b35);
            color: #fff;
            border-radius: 12px;
            text-align: center;
            width: 90%;
            margin: 0 auto;
        }

        .countdown-value {
            font-size: 24px;
            font-weight: bold;
            padding: 10px;
        }

        .countdown-label {
            font-size: 12px;
            text-transform: uppercase;
        }

        .logo-container {
            padding: 20px 0 10px;
            text-align: center;
        }

        .logo-img {
            max-height: 60px;
            max-width: 200px;
        }

        .header-tagline {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 15px;
            backdrop-filter: blur(5px);
        }

        @media only screen and (max-width: 600px) {
            .btn-primary {
                padding: 12px 30px;
                font-size: 16px;
            }

            .countdown-value {
                font-size: 20px;
            }

            .promo-code {
                font-size: 16px;
                padding: 12px 20px;
            }

            .logo-img {
                max-height: 50px;
                max-width: 180px;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f9f9f9; font-family:'Poppins', Arial, sans-serif; color:#333;">
    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:8px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);">
        <!-- HEADER AVEC LOGO -->
        <tr>
            <td class="gradient-bg" style="text-align:center; padding:20px; border-radius: 8px 8px 0 0;">
                <div class="logo-container">
                <span
                    style="color:#fff; font-size:24px; font-weight:bold; display: inline-block; margin-bottom: 10px;">Douxelia</span><br>
                </div>
                <div class="header-tagline">
                    🔥 Promotion Limitée
                </div>
            </td>
        </tr>

        <!-- TITRE -->
        <tr>
            <td style="padding:30px; text-align:center;">
                <h1 style="color:#ff4444; font-size:28px; margin:0; font-weight:700; letter-spacing: -0.5px;">Ventes Flash</h1>
                <p style="color:#666; font-size:16px; margin:10px 0 20px;">
                    Jusqu'à <strong style="color: #ff4444;">-{{ $data['reduction'] ?? '50' }}%</strong> sur une sélection de produits !
                </p>
            </td>
        </tr>

        <!-- COUNTDOWN -->
        <tr>
            <td align="center" style="padding:15px;">
                <table class="countdown-box" width="90%" cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                        <td colspan="3" style="font-size:16px; font-weight:600; padding:10px;">⏰ Offre limitée - Dépêchez-vous !</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;" class="countdown-value">
                            {{$days ?? '02'}}<br><span class="countdown-label">Jours</span>
                        </td>
                        <td style="padding:10px;" class="countdown-value">
                            {{$hours ?? '14'}}<br><span class="countdown-label">Heures</span>
                        </td>
                        <td style="padding:10px;" class="countdown-value">
                            {{$minutes ?? '32'}}<br><span class="countdown-label">Minutes</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- MESSAGE -->
        <tr>
            <td style="padding:20px 30px; text-align:center; font-size:15px; color:#555;">
                Cher(e) <strong>{{$customer_name ?? 'client(e)'}}</strong>,<br><br>
                Ne manquez pas nos <strong style="color: #ff4444;">promotions exceptionnelles</strong> ! Des réductions incroyables sur vos produits préférés, mais attention, les stocks sont limités !
            </td>
        </tr>

        <!-- PRODUITS -->
        @if(isset($products) && count($products) > 0)
            @foreach($products as $product)
                <tr>
                    <td align="center" style="padding:15px 20px;">
                        <table width="100%" cellpadding="0" cellspacing="0" class="product-card">
                            <tr>
                                <td align="center" style="padding:25px 15px; position: relative;">
                                    <!-- Badge réduction -->
                                    <div class="discount-badge">
                                        -{{ $product['reduction'] ?? '30' }}%
                                    </div>
                                    <!-- Image -->
                                    <img src="{{ $product['image_url'] ?? 'https://via.placeholder.com/250x150' }}" alt="{{ $product['name'] }}" class="product-image" style="max-height: 200px;">
                                    <!-- Infos -->
                                    <div style="font-size:18px; font-weight:600; margin-top:15px; color:#333;">{{ $product['name'] ?? 'Produit' }}</div>
                                    <div class="old-price">{{ number_format($product['old_price'] ?? 0, 2) }} FCFA</div>
                                    <div class="new-price">{{ number_format($product['new_price'] ?? 0, 2) }} FCFA</div>
                                    <div class="savings">Vous économisez {{ number_format($product['savings'] ?? 0, 2) }} FCFA</div>
                                    <a href="{{ $product['url'] ?? '#' }}" class="btn-product" style="margin-top: 15px; color: #ff4444;">
                                        Profiter de l'offre
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endforeach
        @else
            <tr><td align="center" style="padding:20px;">Aucune promotion disponible pour le moment.</td></tr>
        @endif

        <!-- CTA PRINCIPAL -->
        <tr>
            <td align="center" style="padding:30px;">
                <a href="{{$shop_url ?? '#'}}" class="btn-primary">
                    Voir toutes les offres
                </a>
            </td>
        </tr>

        <!-- FOOTER -->
        <tr>
            <td align="center" style="padding:20px; background:#f5f5f7; font-size:12px; color:#777; border-radius: 0 0 8px 8px;">
                <p style="margin:0;">&copy; {{ date('Y') }} Douxelia. Tous droits réservés.</p>
                <p style="margin:10px 0 0;">
                    <a href="#" style="color:#ff4444; text-decoration:none; margin: 0 5px;">Politique de confidentialité</a> |
                    <a href="{{route('condGen')}}" style="color:#ff4444; text-decoration:none; margin: 0 5px;">Conditions d'utilisation</a> |
                    <a href="{{$unsubscribe_url}}" style="color:#ff4444; text-decoration:none; margin: 0 5px;">Se désabonner</a>
                </p>
                <p style="margin:10px 0 0; font-size:11px;">
                    Douxelia, Abidjan – Cocody Riviera Deux, Abobo
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
