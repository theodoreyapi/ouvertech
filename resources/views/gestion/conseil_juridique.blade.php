<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conseil Juridique - Ouvertech</title>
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
        .icon-circle {
            background-color: var(--primary-blue);
            color: white;
            width: 80px;
            height: 80px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 2.5rem;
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
                <h1 class="display-4">Conseil Juridique</h1>
                <p class="lead text-muted">Sécurisez vos activités et prenez des décisions éclairées avec notre expertise juridique.</p>
            </div>
        </section>

        <section class="page-content bg-white">
            <div class="container container-xxl">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="{{ URL::asset('gestion/conseil.jpg') }}" class="img-fluid rounded" alt="Conseil Juridique et droit des affaires">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="fw-bold mb-4">Un accompagnement juridique sur mesure</h2>
                        <p class="text-muted mb-4">
                            Naviguer dans le paysage juridique complexe des affaires est un défi. Nos experts vous offrent un accompagnement personnalisé pour la création et la gestion de vos entreprises, la rédaction de contrats et la conformité légale, vous permettant de vous concentrer sur votre croissance.
                        </p>
                        <ul class="list-unstyled">
                            <li class="d-flex align-items-start mb-3">
                                <div class="icon-circle me-3 flex-shrink-0"><i class="fas fa-gavel"></i></div>
                                <div>
                                    <h5 class="fw-bold">Création et structuration d'entreprise</h5>
                                    <p class="text-muted">Nous vous conseillons sur le meilleur statut juridique et vous accompagnons dans toutes les démarches de création.</p>
                                </div>
                            </li>
                            <li class="d-flex align-items-start mb-3">
                                <div class="icon-circle me-3 flex-shrink-0"><i class="fas fa-file-contract"></i></div>
                                <div>
                                    <h5 class="fw-bold">Rédaction et revue de contrats</h5>
                                    <p class="text-muted">Rédaction de contrats commerciaux, baux, accords de partenariat et autres documents légaux pour protéger vos intérêts.</p>
                                </div>
                            </li>
                            <li class="d-flex align-items-start">
                                <div class="icon-circle me-3 flex-shrink-0"><i class="fas fa-balance-scale"></i></div>
                                <div>
                                    <h5 class="fw-bold">Conformité et réglementation</h5>
                                    <p class="text-muted">Nous veillons à ce que votre entreprise respecte toutes les lois et réglementations en vigueur, incluant le droit du travail et la propriété intellectuelle.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-section text-white py-5"
            style="background-image: url('contacts.png'); background-size: cover; background-position: center;">
            <div class="container container-xxl">
                <div class="row justify-content-start">
                    <div class="col-lg-6 col-md-8">
                        <h2 class="display-5 contact-title mb-4">Veuillez nous contacter pour plus d’information sur nos
                            prestations</h2>
                        <p class="lead contact-subtitle mb-5">
                            Notre équipe est prête à répondre à toutes vos questions et à vous accompagner dans vos projets.
                        </p>
                        <div class="d-flex gap-3">
                            <a class="btn btn-outline-light contact-btn-secondary px-4 py-2"
                                href="{{ url('contact') }}">Contactez-nous</a>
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
