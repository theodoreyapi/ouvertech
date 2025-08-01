<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transformation Digitale - Ouvertech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Custom CSS from index.blade.php */

        :root {
            --primary-blue: #007bff;
            /* Example blue, adjust as needed */
            --light-grey: #f8f9fa;
            --dark-text: #343a40;
            --secondary-button-border: #6c757d;
        }

        body {
            font-family: Arial, sans-serif;
            /* Or any preferred font */
            color: var(--dark-text);
        }

        /* Header Styles */
        .custom-navbar {
            border-top: 1px solid #e0e0e0;
            /* Adding top border */
            border-bottom: 1px solid #e0e0e0;
            /* Ensure bottom border is there */
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .logo-text {
            font-weight: bold;
            font-size: 1.5rem;
            color: var(--dark-text);
            /* Adjust logo color if needed */
        }

        .custom-btn {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            border-radius: 0.25rem;
            /* Standard Bootstrap border-radius */
        }

        .custom-btn:hover {
            background-color: #0056b3;
            /* Darker shade on hover */
            border-color: #0056b3;
        }

        /* Responsive adjustments for the container width */
        @media (min-width: 1400px) {
            .container-xxl {
                max-width: 1320px;
                /* Bootstrap's xxl breakpoint default */
            }
        }
        /* Specific page hero and content styles */
        .page-hero {
            background-color: var(--light-grey);
            padding: 6rem 0;
            text-align: center;
        }
        .page-hero h1 {
            font-weight: 600;
        }
        .page-content {
            padding: 5rem 0;
        }
        .expertise-icon {
            font-size: 3rem;
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
        }


        /* Footer Section Styles */
        .footer-section {
            padding-top: 5rem;
            padding-bottom: 3rem;
            background-color: #212529;
            /* Darker background for more appeal, like a deep charcoal or dark blue */
            color: #f8f9fa;
            /* Light text color for contrast */
        }

        .footer-col-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            color: #ffffff;
            /* White title for better visibility */
        }

        .footer-link {
            color: #adb5bd;
            /* Lighter grey for links */
            text-decoration: none;
            line-height: 2.2;
            display: inline-block;
        }

        .footer-link:hover {
            color: var(--primary-blue);
            /* Primary blue on hover */
            text-decoration: underline;
        }

        .footer-logo-text {
            font-weight: bold;
            font-size: 1.5rem;
            color: #ffffff;
            /* White logo text */
        }

        .copyright-text {
            font-size: 0.9rem;
            color: #adb5bd;
            /* Lighter grey for copyright */
        }

        .footer-section .border-bottom {
            border-color: #495057 !important;
            /* Darker border color for contrast on dark background */
        }
    </style>
</head>

<body>
    @include('header')

    <main>
        <section class="page-hero">
            <div class="container container-xxl">
                <h1 class="display-4">Transformation Digitale</h1>
                <p class="lead text-muted">Nous accompagnons votre entreprise dans son évolution vers un avenir numérique performant.</p>
            </div>
        </section>

        <section class="page-content">
            <div class="container container-xxl">
                <div class="row g-5">
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-search expertise-icon"></i>
                            <h4 class="fw-bold mb-3">Audit des SI</h4>
                            <p class="text-muted">Évaluation complète de votre infrastructure et de vos processus pour identifier les opportunités d'amélioration et les risques potentiels.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-lightbulb expertise-icon"></i>
                            <h4 class="fw-bold mb-3">Conseil en Stratégie</h4>
                            <p class="text-muted">Définition d'une feuille de route digitale sur mesure, alignée sur vos objectifs d'affaires et les tendances du marché.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-network-wired expertise-icon"></i>
                            <h4 class="fw-bold mb-3">Architecture des SI</h4>
                            <p class="text-muted">Conception de systèmes d'information robustes, évolutifs et sécurisés pour soutenir la croissance de votre entreprise.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-cloud expertise-icon"></i>
                            <h4 class="fw-bold mb-3">Cloud</h4>
                            <p class="text-muted">Migration et optimisation de vos infrastructures vers le cloud (AWS, Azure, GCP) pour plus de flexibilité et d'efficacité.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-shield-alt expertise-icon"></i>
                            <h4 class="fw-bold mb-3">Cybersécurité</h4>
                            <p class="text-muted">Mise en place de solutions de sécurité avancées pour protéger vos données et vos systèmes contre les menaces numériques.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-brain expertise-icon"></i>
                            <h4 class="fw-bold mb-3">Data et IA</h4>
                            <p class="text-muted">Exploitation de la puissance de vos données grâce à l'analyse et à l'intelligence artificielle pour des décisions plus éclairées.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-laptop-code expertise-icon"></i>
                            <h4 class="fw-bold mb-3">Développement Web</h4>
                            <p class="text-muted">Création de sites web et d'applications modernes, performants et orientés utilisateur pour améliorer votre présence en ligne.</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="text-center">
                            <i class="fas fa-fingerprint expertise-icon"></i>
                            <h4 class="fw-bold mb-3">DevSecOps</h4>
                            <p class="text-muted">Intégration de la sécurité à chaque étape du cycle de développement pour des applications plus sûres dès la conception.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

 @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
