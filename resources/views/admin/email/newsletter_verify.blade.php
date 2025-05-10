<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <title>{{ $title }} | Douxelia</title>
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
            background-color: rgb(213, 13, 253);
            padding: 25px 30px;
            text-align: center;
        }
        
        .logo {
            max-width: 150px;
            margin: 0 auto;
            display: block;
        }
        
        /* Contenu */
        .email-content {
            padding: 40px 30px;
            text-align: center;
        }
        
        h1 {
            color: rgb(213, 13, 253);
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        p {
            margin-bottom: 25px;
            color: #555;
            font-size: 16px;
        }
        
        /* Bouton */
        .btn-primary {
            display: inline-block;
            background-color: rgb(213, 13, 253);
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 500;
            margin: 15px 0 25px;
            transition: background-color 0.3s ease;
            font-size: 16px;
        }
        
        .btn-primary:hover {
            background-color: rgb(138, 9, 164);
        }
        
        /* Section d'informations */
        .info-section {
            background-color: #f7f9fd;
            padding: 20px 30px;
            margin-top: 15px;
            border-radius: 6px;
            border-left: 4px solid rgb(213, 13, 253);
        }
        
        .info-section p {
            font-size: 14px;
            margin: 0;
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
        }
        
        .social-icon img {
            width: 16px;
            vertical-align: middle;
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
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- En-tête -->
        <div class="email-header">
            <!-- <img src="https://th.bing.com/th/id/OIP.2dZnRvpjgYYYFrTmFdyUmwHaHa?rs=1&pid=ImgDetMain" alt="Douxelia" class="logo" style="color: #ffffff; font-size: 24px; font-weight: bold;"> -->
             <p style="color: #ffffff; font-size: 24px">Douxelia</p>
        </div>
        
        <!-- Contenu principal -->
        <div class="email-content">
            <h1>Bienvenue chez Douxelia !</h1>

            @php
                $isnewsletter = isset($isnewsletter) ? $isnewsletter : false;
            @endphp
            
            <p>{{ $isnewsletter ? 'Merci de vous être abonné à notre newsletter. Restez à l’écoute pour des offres exclusives et des nouvelles passionnantes !' : 'Merci de vous être inscrit à notre boutique en ligne. Nous sommes ravis de vous compter parmi notre communauté de clients.'}}</p>
            
            <p>{{ $isnewsletter ? 'Merci de confirmer votre abonnement à notre newsletter en cliquant sur le bouton ci-dessous :' : 'Pour finaliser votre inscription et accéder à toutes les fonctionnalités de notre site, veuillez confirmer votre adresse e-mail en cliquant sur le bouton ci-dessous :'}}</p>
            
            <a href="{{ $verifyUrl }}" class="btn btn-primary">Confirmer mon adresse e-mail</a>
            
            <p style="font-size: 14px; color: #777;">Ce lien est valable pendant 24 heures. Si vous n'avez pas créé de compte sur Douxelia, veuillez ignorer cet e-mail.</p>
            
            <div class="info-section">
                <p>En confirmant votre compte, vous pourrez :</p>
                @if ($isnewsletter)
                    <ul style="text-align: left; color: #555;">
                        <li>Recevoir des mises à jour régulières sur nos nouveaux produits, promotions et événements exclusifs.</li>
                    </ul>
                @else
                    <p>En confirmant votre compte, vous pourrez :</p>
                    <ul style="text-align: left; color: #555;">
                        <li>Suivre vos commandes en temps réel</li>
                        <li>Enregistrer vos articles favoris</li>
                        <li>Bénéficier d'offres exclusives</li>
                        <li>Profiter d'une expérience d'achat personnalisée</li>
                    </ul>
                @endif
            </div>
        </div>
        
        <!-- Pied de page -->
        <div class="email-footer">
            <div class="social-links">
                <a href="#" class="social-icon" style="text-decoration: none; color: #ffffff;">f</a>
                <a href="#" class="social-icon" style="text-decoration: none; color: #ffffff;">i</a>
                <a href="#" class="social-icon" style="text-decoration: none; color: #ffffff;">t</a>
            </div>
            
            <p>© 2025 Douxelia. Tous droits réservés.</p>
            
            <div class="footer-links">
                <a href="#">Politique de confidentialité</a> | 
                <a href="#">Conditions d'utilisation</a> | 
                <a href="#">Centre d'aide</a>
            </div>
            
            <p style="font-size: 12px; margin-top: 15px;">
                Cet e-mail vous a été envoyé suite à votre inscription sur Douxelia.
                <br>Si vous avez des questions, n'hésitez pas à contacter notre service client à <a href="mailto:douxeliaboutique@gmail.com" style="color: rgb(213, 13, 253);">support@douxelia.com</a>
            </p>
        </div>
    </div>
</body>
</html>
