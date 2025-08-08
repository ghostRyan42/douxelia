<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveaux Produits | Douxelia</title>
    <!--[if mso]>
    <style type="text/css">
        .fallback-font {
            font-family: Arial, sans-serif;
        }
    </style>
    <![endif]-->
</head>
<body style="margin:0; padding:0; font-family:Arial, sans-serif; line-height:1.6; color:#333; background-color:#f4f4f4;">
    <!-- Conteneur principal -->
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px; background-color:#ffffff; margin:20px auto; border-radius:8px; overflow:hidden;">

        <!-- En-tête simple mais élégant -->
        <tr>
            <td style="background-color:#6366f1; padding:40px 30px; text-align:center;">
                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td align="center">
                            <div style="background-color:#ffffff; color:#6366f1; padding:8px 20px; border-radius:20px; font-size:12px; font-weight:bold; text-transform:uppercase; letter-spacing:1px; margin-bottom:20px; display:inline-block;">
                                ✨ Nouveautés
                            </div>
                            <h1 style="color:#ffffff; font-size:32px; font-weight:bold; margin:0 0 5px 0; letter-spacing:1px;">Douxelia</h1>
                            <p style="color:rgba(255,255,255,0.9); margin:0; font-size:14px;">Boutique de Mode Premium</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Contenu principal -->
        <tr>
            <td style="padding:40px 30px;">

                <!-- Titre principal -->
                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td align="center" style="padding-bottom:30px;">
                            <h1 style="color:#6366f1; font-size:28px; font-weight:bold; margin:0 0 15px 0; text-align:center;">Découvrez nos Nouveautés</h1>
                            <p style="color:#666; font-size:18px; margin:0; font-weight:normal;">Les dernières tendances viennent d'arriver ! ✨</p>
                        </td>
                    </tr>
                </table>

                <!-- Message personnalisé -->
                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color:#f8faff; border-radius:8px; border-left:4px solid #6366f1; margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px;">
                            <p style="margin:0 0 15px 0; color:#555; font-size:16px;">Chère <strong style="color:#6366f1;">{{$customer_name ?? 'cliente'}}</strong>,</p>
                            <p style="margin:0; color:#555; font-size:16px; line-height:1.5;">Nous sommes ravis de vous présenter notre toute dernière collection ! Des pièces soigneusement sélectionnées pour sublimer votre style.</p>
                        </td>
                    </tr>
                </table>

                <!-- Grille de produits - Version Gmail friendly -->
                @foreach($products as $index => $product)
                    @if($index % 2 == 0)
                    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
                        <tr>
                    @endif

                            <td width="50%" align="center" valign="top" style="padding:10px;">
                                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border:2px solid #f1f5f9; border-radius:12px; padding:20px;">
                                    <!-- Image produit -->
                                    <tr>
                                        <td align="center" style="padding-bottom:15px;">
                                            <div style="width:100%; height:160px; background-color:#f1f5f9; border-radius:8px; margin-bottom:15px; text-align:center; vertical-align:middle; position:relative; overflow:hidden;">
                                                @if($product['image_url'])
                                                    <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}" style="width:100%; height:100%; object-fit:cover; border-radius:8px; display:block;">
                                                @else
                                                    <table width="100%" height="160" border="0" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td align="center" valign="middle" style="color:#999; font-size:14px;">
                                                                <div style="font-size:30px; margin-bottom:5px;">📸</div>
                                                                Image produit
                                                            </td>
                                                        </tr>
                                                    </table>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Badge produit -->
                                    <tr>
                                        <td align="center" style="padding-bottom:10px;">
                                            <span style="background-color:#10b981; color:#ffffff; padding:4px 12px; border-radius:15px; font-size:11px; font-weight:bold; text-transform:uppercase; letter-spacing:0.5px;">
                                                {{ $product['badge'] ?? 'Nouveau' }}
                                            </span>
                                        </td>
                                    </tr>

                                    <!-- Nom produit -->
                                    <tr>
                                        <td align="center" style="padding-bottom:8px;">
                                            <h3 style="font-weight:bold; color:#1f2937; margin:0; font-size:16px; line-height:1.3;">{{ $product['name'] }}</h3>
                                        </td>
                                    </tr>

                                    <!-- Prix -->
                                    <tr>
                                        <td align="center" style="padding-bottom:15px;">
                                            <div style="color:#6366f1; font-weight:bold; font-size:20px;">€{{ number_format($product['price'], 2) }}</div>
                                        </td>
                                    </tr>

                                    <!-- Bouton -->
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $product['url'] }}" style="display:inline-block; background-color:#6366f1; color:#ffffff; text-decoration:none; padding:10px 24px; border-radius:25px; font-weight:bold; font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">
                                                Découvrir
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            </td>

                    @if($index % 2 == 1 || $loop->last)
                        </tr>
                    </table>
                    @endif
                @endforeach

                <!-- Bouton principal -->
                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin:30px 0;">
                    <tr>
                        <td align="center">
                            <a href="{{$shop_url ?? '#'}}" style="display:inline-block; background-color:#6366f1; color:#ffffff; text-decoration:none; padding:16px 40px; border-radius:30px; font-weight:bold; font-size:16px; text-transform:uppercase; letter-spacing:1px;">
                                ✨ Voir toute la collection ✨
                            </a>
                        </td>
                    </tr>
                </table>

                <!-- Section avantages -->
                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color:#f8faff; border-radius:12px; padding:25px; margin-top:30px;">
                    <tr>
                        <td>
                            <h3 style="color:#6366f1; margin:0 0 20px 0; font-size:18px; text-align:center; font-weight:bold;">Pourquoi choisir nos nouveautés ?</h3>

                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="33.33%" align="center" valign="top" style="padding:10px;">
                                        <div style="background-color:#6366f1; color:#ffffff; width:50px; height:50px; border-radius:25px; text-align:center; line-height:50px; font-size:20px; margin:0 auto 10px auto;">✨</div>
                                        <div style="font-size:14px; color:#374151; font-weight:bold; margin-bottom:3px;">Qualité Premium</div>
                                        <div style="font-size:12px; color:#6b7280;">Matériaux d'exception</div>
                                    </td>
                                    <td width="33.33%" align="center" valign="top" style="padding:10px;">
                                        <div style="background-color:#10b981; color:#ffffff; width:50px; height:50px; border-radius:25px; text-align:center; line-height:50px; font-size:20px; margin:0 auto 10px auto;">🚚</div>
                                        <div style="font-size:14px; color:#374151; font-weight:bold; margin-bottom:3px;">Livraison Rapide</div>
                                        <div style="font-size:12px; color:#6b7280;">Chez vous en 24-48h</div>
                                    </td>
                                    <td width="33.33%" align="center" valign="top" style="padding:10px;">
                                        <div style="background-color:#f59e0b; color:#ffffff; width:50px; height:50px; border-radius:25px; text-align:center; line-height:50px; font-size:20px; margin:0 auto 10px auto;">💎</div>
                                        <div style="font-size:14px; color:#374151; font-weight:bold; margin-bottom:3px;">Design Unique</div>
                                        <div style="font-size:12px; color:#6b7280;">Créations exclusives</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer simplifié -->
        <tr>
            <td style="background-color:#374151; padding:30px; text-align:center;">

                <!-- Réseaux sociaux -->
                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
                    <tr>
                        <td align="center">
                            <h4 style="color:#ffffff; margin:0 0 15px 0; font-size:16px;">Suivez-nous</h4>
                            <a href="#" style="display:inline-block; margin:0 8px; width:40px; height:40px; background-color:#6366f1; border-radius:20px; text-align:center; line-height:40px; color:#ffffff; text-decoration:none; font-size:16px;">f</a>
                            <a href="#" style="display:inline-block; margin:0 8px; width:40px; height:40px; background-color:#10b981; border-radius:20px; text-align:center; line-height:40px; color:#ffffff; text-decoration:none; font-size:16px;">📷</a>
                            <a href="#" style="display:inline-block; margin:0 8px; width:40px; height:40px; background-color:#f59e0b; border-radius:20px; text-align:center; line-height:40px; color:#ffffff; text-decoration:none; font-size:16px;">@</a>
                        </td>
                    </tr>
                </table>

                <!-- Informations légales -->
                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="border-top:1px solid #4b5563; padding-top:20px;">
                    <tr>
                        <td align="center">
                            <p style="margin:0 0 15px 0; color:#d1d5db; font-size:13px;">© 2025 <strong>Douxelia</strong>. Tous droits réservés.</p>

                            <p style="margin:0 0 15px 0; font-size:12px;">
                                <a href="#" style="color:#93c5fd; text-decoration:none; margin:0 10px;">Politique de confidentialité</a>
                                <span style="color:#6b7280;">•</span>
                                <a href="{{route('condGen')}}" style="color:#93c5fd; text-decoration:none; margin:0 10px;">Conditions d'utilisation</a>
                                <span style="color:#6b7280;">•</span>
                                <a href="#" style="color:#93c5fd; text-decoration:none; margin:0 10px;">Centre d'aide</a>
                            </p>

                            <div style="background-color:#4b5563; padding:15px; border-radius:8px; margin-top:15px;">
                                <p style="font-size:11px; margin:0 0 8px 0; color:#d1d5db; line-height:1.4;">
                                    Vous recevez cet e-mail car vous êtes abonné(e) à notre newsletter.
                                </p>
                                <p style="font-size:11px; margin:0; color:#d1d5db;">
                                    <a href="#" style="color:#fca5a5; text-decoration:none;">Se désabonner</a>
                                    <span style="color:#6b7280; margin:0 8px;">•</span>
                                    <a href="mailto:douxeliaboutique@gmail.com" style="color:#93c5fd; text-decoration:none;">Nous contacter</a>
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
