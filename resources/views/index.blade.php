<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ouvertech - Votre Partenaire Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Custom CSS for Ouvertech Homepage */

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
            overflow-x: hidden;
            /* Prevents horizontal scroll from animations */
        }

        /* Header Styles */
        .custom-navbar {
            border-bottom: 1px solid #e0e0e0;
            /* Light border at the bottom of the header */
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

        /* Hero Section Styles */
        .hero-section {
            padding-top: 8rem;
            /* More padding at the top */
            padding-bottom: 8rem;
            /* More padding at the bottom */
            background-color: var(--light-grey);
            /* Light background for the hero section */
            border: 1px solid #e0e0e0;
            /* Border as seen in the image */
            margin: 20px 0;
            /* Margin top/bottom to separate it from header and gallery */
            border-radius: 0.5rem;
            /* Slightly rounded corners */
        }

        .hero-title {
            font-weight: 600;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #6c757d;
        }

        .hero-btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }

        .hero-btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .hero-btn-secondary {
            border-color: var(--secondary-button-border);
            color: var(--secondary-button-border);
        }

        .hero-btn-secondary:hover {
            background-color: var(--secondary-button-border);
            color: white;
        }

        /* Image Gallery Styles */
        .image-gallery {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        .image-gallery img {
            width: 100%;
            height: 200px;
            /* Fixed height for consistency */
            object-fit: cover;
            /* Ensures images cover the area without distortion */
            border-radius: 0.5rem;
            /* Rounded corners for images */
        }

        /* Responsive adjustments for the container width */
        @media (min-width: 1400px) {
            .container-xxl {
                max-width: 1320px;
                /* Bootstrap's xxl breakpoint default */
            }
        }

        /* Specific styling for the header's top and bottom border as per image */
        .custom-navbar {
            border-top: 1px solid #e0e0e0;
            /* Adding top border */
            border-bottom: 1px solid #e0e0e0;
            /* Ensure bottom border is there */
        }

        /* Innovation Section Styles */
        .innovation-section {
            padding-top: 6rem;
            padding-bottom: 6rem;
            background-color: white;
            /* Assuming a white background */
        }

        .section-label {
            font-size: 0.9rem;
            letter-spacing: 0.1em;
        }

        .section-title {
            font-weight: 700;
            line-height: 1.3;
        }

        .section-description {
            color: #495057;
            font-size: 1rem;
        }

        .innovation-btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }

        .innovation-btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .innovation-btn-secondary {
            border-color: var(--secondary-button-border);
            color: var(--secondary-button-border);
        }

        .innovation-btn-secondary:hover {
            background-color: var(--secondary-button-border);
            color: white;
        }

        /* Team Section Styles */
        .team-section {
            padding-top: 6rem;
            padding-bottom: 6rem;
            background-color: var(--light-grey);
            /* Light background for the section */
        }

        .team-member {
            padding: 1.5rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            /* Subtle shadow for cards */
            height: 100%;
            /* Ensure cards have consistent height */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .team-member img {
            width: 150px;
            /* Adjust size of profile pictures */
            height: 150px;
            object-fit: cover;
            border: 3px solid var(--primary-blue);
            /* Blue border around profile pictures */
            margin: 0 auto 1rem;
            /* Center image and add bottom margin */
            display: block;
            /* Ensure margin auto works for centering */
        }

        .member-name {
            font-weight: 600;
            font-size: 1.3rem;
            color: var(--dark-text);
        }

        .member-title {
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
        }

        .member-description {
            min-height: 60px;
            /* Ensure consistent height for descriptions */
            margin-bottom: 1rem;
            color: #555;
        }

        .social-icons a {
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .social-icons a:hover {
            color: var(--primary-blue) !important;
        }

        /* Recruitment Section Styles */
        .recruitment-section {
            padding-top: 6rem;
            padding-bottom: 6rem;
            background-color: white;
            /* As per the image */
        }

        .recruitment-title {
            font-weight: 700;
            color: var(--dark-text);
        }

        .recruitment-subtitle {
            color: #6c757d;
        }

        .recruitment-btn {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
            font-weight: 500;
            padding: 0.75rem 2rem;
            border-radius: 0.25rem;
        }

        .recruitment-btn:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        /* Partners/Clients Section Styles */
        .partners-section {
            padding-top: 5rem;
            padding-bottom: 5rem;
            background-color: #ebf2ff;
            /* Lighter background for this section */
        }

        .partners-intro {
            font-size: 1.25rem;
            font-weight: 500;
            color: var(--dark-text);
        }

        .partner-logo {
            max-height: 50px;
            /* Adjust as needed for logo size */
            opacity: 0.7;
            /* Slightly faded as in the example */
            transition: opacity 0.3s ease, filter 0.3s ease;
            filter: grayscale(100%);
        }

        .partner-logo:hover {
            opacity: 1;
            /* Full opacity on hover */
            filter: grayscale(0%);
        }

        /* Key Figures Section Styles */
        .key-figures-section {
            padding-top: 6rem;
            padding-bottom: 6rem;
            background-color: white;
            /* White background as per the image */
        }

        .key-figures-section img {
            border-radius: 0.5rem;
            /* Rounded corners for the image */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            /* Subtle shadow for depth */
        }

        .key-figures-title {
            font-weight: 700;
            line-height: 1.2;
            color: var(--dark-text);
        }

        .key-figures-description {
            font-size: 1.15rem;
            color: #495057;
        }

        .key-figure-number {
            color: var(--dark-text);
            font-size: 3.5rem;
            /* Larger font size for the numbers */
        }

        .key-figure-text {
            font-size: 1rem;
            line-height: 1.5;
        }

        /* Adjust padding for numbers on smaller screens if needed */
        @media (max-width: 575.98px) {
            .key-figure-number {
                font-size: 2.5rem;
            }
        }

        /* Training and Certifications Section Styles */
        .training-section {
            padding-top: 6rem;
            padding-bottom: 6rem;
            background-color: var(--light-grey);
            /* Light grey background as per the image */
        }

        .training-title {
            font-weight: 700;
            line-height: 1.2;
            color: var(--dark-text);
        }

        .training-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            /* Subtle shadow */
            height: 100%;
            /* Ensure consistent card heights */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            /* Center content horizontally within the card */
        }

        .icon-wrapper {
            background-color: white;
            /* Match card background */
            border-radius: 50%;
            padding: 1.2rem;
            display: inline-flex;
            /* For centering the icon itself */
            align-items: center;
            justify-content: center;
            border: 1px solid #e0e0e0;
            /* Light border around the icon wrapper */
        }

        .training-icon {
            font-size: 2.5rem;
            /* Size of the icons */
            color: var(--dark-text);
            /* Icon color */
        }

        .card-title {
            font-weight: 600;
            font-size: 1.25rem;
            line-height: 1.4;
            color: var(--dark-text);
        }

        .card-text {
            font-size: 0.95rem;
            min-height: 50px;
            /* Ensure consistent height for text */
        }

        .learn-more-link {
            color: var(--primary-blue);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
            white-space: nowrap;
            /* Prevents "En savoir plus" from breaking on multiple lines */
        }

        .learn-more-link:hover {
            color: #0056b3;
        }

        /* Expertise Section Styles */
        .expertise-section {
            padding-top: 6rem;
            padding-bottom: 6rem;
            background-color: white;
            /* White background as per the image */
        }

        .expertise-title {
            font-weight: 700;
            line-height: 1.2;
            color: var(--dark-text);
        }

        .expertise-description {
            font-size: 1.15rem;
            color: #495057;
        }

        .expertise-card {
            background-color: white;
            /* Cards are white on white background for subtle effect */
            border-radius: 0.5rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.03);
            /* Very subtle shadow */
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            /* Align content to the top */
            align-items: center;
            border: 1px solid #f0f0f0;
            /* Light border to define cards on white background */
        }

        /* Reusing .icon-wrapper and .training-icon styles from the training section for consistency */
        /* If you want different styles for expertise icons, create new classes */

        .expertise-card .card-title {
            font-weight: 600;
            font-size: 1.25rem;
            line-height: 1.4;
            color: var(--dark-text);
        }

        .expertise-card .card-text {
            font-size: 0.95rem;
            min-height: 40px;
            /* Adjust min-height as needed for descriptions */
            color: #555;
        }

        /* Contact Section Styles */
        .contact-section {
            padding-top: 8rem;
            padding-bottom: 8rem;
            position: relative;
            color: white;
            /* Ensure text is white over dark background */
        }

        /* Add a subtle overlay to make text more readable on background image */
        .contact-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.4);
            /* Dark overlay */
            z-index: 0;
        }

        .contact-section>.container {
            position: relative;
            /* Ensure content is above the overlay */
            z-index: 1;
        }

        .contact-title {
            font-weight: 700;
            line-height: 1.2;
        }

        .contact-subtitle {
            font-size: 1.15rem;
            max-width: 500px;
            /* Limit width of subtitle for better readability */
        }

        .contact-btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }

        .contact-btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .contact-btn-secondary {
            border-color: white;
            color: white;
        }

        .contact-btn-secondary:hover {
            background-color: white;
            color: var(--primary-blue);
        }

        /* Newsletter Section Styles */
        .newsletter-section {
            padding-top: 5rem;
            padding-bottom: 5rem;
            background-color: white;
            /* White background as per the image */
            border-top: 1px solid #f0f0f0;
            /* Subtle top border */
        }

        .newsletter-title {
            font-weight: 700;
            color: var(--dark-text);
        }

        .newsletter-description {
            font-size: 0.95rem;
        }

        .newsletter-section .form-control {
            border-radius: 0.25rem;
            height: calc(3.5rem + 2px);
            /* Adjust height to match button if needed */
        }

        .newsletter-btn {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
            font-weight: 500;
            padding: 0.75rem 2rem;
            border-radius: 0.25rem;
            min-width: 120px;
            /* Ensure button has a minimum width */
        }

        .newsletter-btn:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .newsletter-section .text-muted a {
            color: var(--primary-blue) !important;
            /* Force link color to blue */
        }

        .newsletter-section .text-muted a:hover {
            text-decoration: none !important;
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


        /* New CSS for Animations */
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Custom delays for staggered animations */
        .animate-delay-1 {
            transition-delay: 0.2s;
        }

        .animate-delay-2 {
            transition-delay: 0.4s;
        }

        .animate-delay-3 {
            transition-delay: 0.6s;
        }
    </style>
</head>

<body>

    @include('header')

    <section class="hero-section text-center py-5 animate-on-scroll">
        <div class="container container-xxl">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 hero-title mb-4 animate-on-scroll animate-delay-1">Bienvenue chez Ouvertech,
                        <br> votre partenaire digital.</h1>
                    <p class="lead hero-subtitle mb-5 animate-on-scroll animate-delay-2">
                        Nous sommes spécialisés dans la transformation digitale et l'innovation technologique.
                        Découvrez comment nos solutions peuvent propulser votre entreprise vers l'avenir.
                    </p>
                    <div class="d-flex justify-content-center gap-3 animate-on-scroll animate-delay-3">
                        <a class="btn btn-primary hero-btn-primary px-4 py-2" href="#nous-sommes">En savoir plus</a>
                        <a href="{{ url('contact') }}"
                            class="btn btn-outline-secondary hero-btn-secondary px-4 py-2">Contact</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="image-gallery py-5">
        <div class="container-fluid container-xxl">
            <div class="row g-3">
                <div class="col-12 col-md-12 col-lg-12 animate-on-scroll">
                    <img style="height: auto" src="{{ URL::asset('accueil.png') }}" class="img-fluid rounded"
                        alt="Person on couch with phone">
                </div>
            </div>
        </div>
    </section>

    <section class="innovation-section py-5" id="nous-sommes">
        <div class="container container-xxl">
            <div class="row justify-content-center">
                <div class="col-lg-12 animate-on-scroll">
                    <span class="section-label text-uppercase fw-bold text-secondary mb-2 d-block">Qui
                        sommes-nous</span>
                    <h2 class="display-5 section-title mb-3">Votre partenaire<br>technologique</h2>
                    <p class="lead section-description mb-4">
                    <p>
                        Ouvertech est un cabinet de conseil et de formation spécialisé en technologies du numérique,
                        architecture et sécurité des systèmes d'information, cloud computing, automatisation de
                        processus, développement web et applicatif, intelligence artificielle, stratégie et gestion
                        d’entreprise.
                    </p>
                    <p>
                        Nous accompagnons les organisations dans leur transformation digitale, la montée en compétences
                        de leurs équipes et l’optimisation de leurs systèmes d'information. Grâce à notre expertise
                        multisectorielle et notre approche centrée sur la valeur, Ouvertech est votre partenaire de
                        confiance vers la performance numérique durable.
                    </p>
                    <p>
                        Notre engagement est de fournir des services d'excellence, portés par une équipe d'experts
                        passionnés et certifiés, pour garantir la réussite et la croissance de nos clients.
                    </p>
                    </p>
                    <div class="d-flex gap-3">
                        <a href="{{ url('contact') }}"
                            class="btn btn-outline-secondary innovation-btn-secondary px-4 py-2">Contactez-nous</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team-section py-5" id="equipes">
        <div class="container container-xxl">
            <div class="row text-center mb-5 animate-on-scroll">
                <div class="col-12">
                    <span class="section-label text-uppercase fw-bold text-secondary mb-2 d-block">Équipe</span>
                    <h2 class="display-5 section-title">Notre Équipe</h2>
                    <p class="lead section-description">Rencontrez les experts qui dirigent notre entreprise.</p>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 animate-on-scroll">
                    <div class="team-member text-center">
                        <img src="{{ URL('photo-ib.jpeg') }}" class="img-fluid rounded-circle mb-3"
                            alt="Ibrahim CAMARA">
                        <h4 class="member-name mb-1">Ibrahim CAMARA</h4>
                        <p class="member-title text-secondary">Directeur de la transformation et de la stratégie</p>
                        <p class="member-description small text-muted px-3">
                            Passionné par l'innovation et la transformation digitale, il guide notre vision stratégique.
                        </p>
                        <div class="social-icons mb-3">
                            <a href="https://www.linkedin.com/in/ibrahim-camara-45b8b612a/" target="_blank"
                                class="text-dark me-2"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3 animate-on-scroll animate-delay-1">
                    <div class="team-member text-center">
                        <img src="{{ URL('photo-ibe.jpeg') }}" class="img-fluid rounded-circle mb-3"
                            alt="Mariam DOUMBOUYA">
                        <h4 class="member-name mb-1">Mariam DOUMBOUYA</h4>
                        <p class="member-title text-secondary">Directrice du pôle gestions des entreprises</p>
                        <p class="member-description small text-muted px-3">
                            Experte en fiscalité, excellente conseillère juridique, elle fait de la gestion des
                            entreprises un levier de transformation durable.
                        </p>
                        <div class="social-icons mb-3">
                            <a href="https://www.linkedin.com/in/mariam-shana-doumbouya-6a3b471b5/" target="_blank"
                                class="text-dark me-2"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="partners-section py-5">
        <div class="container container-xxl">
            <div class="row justify-content-center text-center animate-on-scroll">
                <h2 class="display-5 recruitment-title mb-3">Nos clients</h2>
            </div>
            <div class="row align-items-center justify-content-center g-4">
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll">
                    <img src="{{ URL::asset('digitale/canada.png') }}" class="img-fluid partner-logo"
                        alt="Webflow Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-1">
                    <img src="{{ URL::asset('digitale/credit-agricole.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-2">
                    <img src="{{ URL::asset('digitale/idemia.png') }}" class="img-fluid partner-logo"
                        alt="Webflow Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-3">
                    <img src="{{ URL::asset('digitale/klesia.png') }}" class="img-fluid partner-logo" alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll">
                    <img src="{{ URL::asset('digitale/orange.png') }}" class="img-fluid partner-logo"
                        alt="Webflow Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-1">
                    <img src="{{ URL::asset('digitale/oreal.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-2">
                    <img src="{{ URL::asset('digitale/scam.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-3">
                    <img src="{{ URL::asset('digitale/sg.png') }}" class="img-fluid partner-logo" alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll">
                    <img src="{{ URL::asset('digitale/vallourec.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-1">
                    <img src="{{ URL::asset('digitale/vinci.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-2">
                    <img src="{{ URL::asset('digitale/suez.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-3">
                    <img src="{{ URL::asset('digitale/total.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
            </div>
            <br>
            <div class="row align-items-center justify-content-center g-4">
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll">
                    <img src="{{ URL::asset('gestion/afig.png') }}" class="img-fluid partner-logo"
                        alt="Webflow Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-1">
                    <img src="{{ URL::asset('gestion/clarins.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-2">
                    <img src="{{ URL::asset('gestion/dron.png') }}" class="img-fluid partner-logo"
                        alt="Webflow Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-3">
                    <img src="{{ URL::asset('gestion/first.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll">
                    <img src="{{ URL::asset('gestion/inpi.png') }}" class="img-fluid partner-logo"
                        alt="Webflow Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-1">
                    <img src="{{ URL::asset('gestion/kpmg.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-2">
                    <img src="{{ URL::asset('gestion/mazars.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-3">
                    <img src="{{ URL::asset('gestion/pambrun.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll">
                    <img src="{{ URL::asset('gestion/sunu.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-1">
                    <img src="{{ URL::asset('gestion/tresor.png') }}" class="img-fluid partner-logo"
                        alt="Relume Logo">
                </div>
                <div class="col-6 col-md-4 col-lg-2 text-center animate-on-scroll animate-delay-2">
                    <img src="{{ URL::asset('gestion/uba.png') }}" class="img-fluid partner-logo" alt="Relume Logo">
                </div>
            </div>
        </div>
    </section>

    <section class="key-figures-section py-5" id="chiffres">
        <div class="container container-xxl">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0 animate-on-scroll">
                    <img src="{{ URL::asset('chiffres.png') }}" class="img-fluid rounded" alt="Meeting discussion">
                </div>
                <div class="col-lg-6">
                    <h2 class="display-5 key-figures-title mb-4 animate-on-scroll animate-delay-1">
                        Découvrez nos chiffres clés <br>qui témoignent de notre succès chez Ouvertech.
                    </h2>
                    <p class="lead key-figures-description mb-5 animate-on-scroll animate-delay-2">
                        Chez Ouvertech, nous avons transformé des centaines d'entreprises grâce à nos solutions
                        innovantes.
                        Nos résultats parlent d'eux-mêmes et illustrent notre engagement envers l'excellence.
                    </p>
                    <div class="row">
                        <div class="col-sm-6 mb-4 mb-sm-0 animate-on-scroll animate-delay-3">
                            <h3 class="key-figure-number display-4 fw-bold mb-1">95%</h3>
                            <p class="key-figure-text text-muted">Taux de satisfaction client exceptionnel.</p>
                        </div>
                        <div class="col-sm-6 animate-on-scroll animate-delay-4">
                            <h3 class="key-figure-number display-4 fw-bold mb-1">120</h3>
                            <p class="key-figure-text text-muted">Projets réalisés avec succès dans divers secteurs.
                            </p>
                        </div>
                        <div class="col-sm-6 animate-on-scroll animate-delay-5">
                            <h3 class="key-figure-number display-4 fw-bold mb-1">+150</h3>
                            <p class="key-figure-text text-muted">Personnes formées.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="training-section py-5">
        <div class="container container-xxl">
            <div class="row text-center mb-5 animate-on-scroll">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 training-title mb-4">
                        Découvrez nos formations et certifications pour booster vos compétences professionnelles.
                    </h2>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4 animate-on-scroll">
                    <div class="training-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-users-cog training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Formations adaptées aux besoins<br>du marché et aux nouvelles
                            technologies.</h4>
                        <p class="card-text text-muted mb-4">
                            Nos programmes sont conçus pour vous préparer aux défis de demain.
                        </p>
                        <a href="{{ url('contact') }}" class="learn-more-link">En savoir plus <i
                                class="fas fa-chevron-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-md-4 animate-on-scroll animate-delay-1">
                    <div class="training-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-award training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Certifications reconnues pour<br>valider vos compétences et
                            renforcer votre CV.</h4>
                        <p class="card-text text-muted mb-4">
                            Obtenez des certifications qui vous ouvriront des portes dans votre carrière.
                        </p>
                        <a href="{{ url('contact') }}" class="learn-more-link">En savoir plus <i
                                class="fas fa-chevron-right ms-1"></i></a>
                    </div>
                </div>

                <div class="col-md-4 animate-on-scroll animate-delay-2">
                    <div class="training-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-cloud training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Formations en cloud et<br>intelligence artificielle pour rester à
                            la pointe.</h4>
                        <p class="card-text text-muted mb-4">
                            Développez vos compétences dans des domaines en forte demande sur le marché.
                        </p>
                        <a href="{{ url('contact') }}" class="learn-more-link">En savoir plus <i
                                class="fas fa-chevron-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="expertise-section py-5">
        <div class="container container-xxl">
            <div class="row text-center mb-5 animate-on-scroll">
                <div class="col-lg-8 mx-auto">
                    <span class="section-label text-uppercase fw-bold text-secondary mb-2 d-block">Expertise</span>
                    <h2 class="display-5 expertise-title mb-4">
                        Découvrez nos expertises en<br>technologies avancées et gestion d'entreprise.
                    </h2>
                    <p class="lead expertise-description">
                        Chez Ouvertech, nous combinons innovation technologique et expertise en gestion pour vous offrir
                        des solutions complètes,
                        durables et adaptées à vos enjeux stratégiques.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4 animate-on-scroll">
                    <div class="expertise-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-cloud training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Solutions Cloud et<br>Intelligence Artificielle</h4>
                        <p class="card-text text-muted">
                            Déploiement d’infrastructures cloud sécurisées, intégration d’IA pour l’automatisation et
                            l’optimisation de vos processus métiers.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 animate-on-scroll animate-delay-1">
                    <div class="expertise-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-chart-line training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Audit et Conseil en<br>Transformation Digitale</h4>
                        <p class="card-text text-muted">
                            Analyse de votre organisation, accompagnement stratégique et mise en place de solutions
                            adaptées pour réussir votre transition numérique.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 animate-on-scroll animate-delay-2">
                    <div class="expertise-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-laptop-code training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Développement Web et<br>Applications Personnalisées</h4>
                        <p class="card-text text-muted">
                            Conception et développement de sites web, plateformes et applications sur mesure pour
                            renforcer votre performance digitale.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 animate-on-scroll">
                    <div class="expertise-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-balance-scale training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Juridique</h4>
                        <p class="card-text text-muted">
                            Accompagnement légal pour sécuriser vos activités, protéger vos contrats, et assurer la
                            conformité réglementaire de vos projets.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 animate-on-scroll animate-delay-1">
                    <div class="expertise-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-piggy-bank training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Optimisation fiscale</h4>
                        <p class="card-text text-muted">
                            Stratégies fiscales efficaces pour réduire vos charges, maximiser vos bénéfices et garantir
                            la conformité légale.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 animate-on-scroll animate-delay-2">
                    <div class="expertise-card text-center p-4">
                        <div class="icon-wrapper mb-3">
                            <i class="fas fa-calculator training-icon"></i>
                        </div>
                        <h4 class="card-title mb-2">Comptabilité</h4>
                        <p class="card-text text-muted">
                            Gestion comptable complète et fiable, incluant le suivi des finances, la production de
                            bilans et la conformité aux normes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-section text-white py-5"
        style="background-image: url('contacts.png'); background-size: cover; background-position: center;">
        <div class="container container-xxl">
            <div class="row justify-content-start animate-on-scroll">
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

    <section class="recruitment-section text-center py-5">
        <div class="container container-xxl">
            <div class="row justify-content-center animate-on-scroll">
                <div class="col-lg-8">
                    <h2 class="display-5 recruitment-title mb-3">Nous recrutons !</h2>
                    <p class="lead recruitment-subtitle mb-4">Rejoignez notre équipe dynamique et innovante.</p>
                    <a href="{{ url('carriere') }}" class="btn btn-primary recruitment-btn px-4 py-2">Postuler</a>
                </div>
            </div>
        </div>
    </section>

    <section class="newsletter-section py-5">
        <div class="container container-xxl">
            <div class="row align-items-center animate-on-scroll">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h3 class="newsletter-title mb-2">Abonnez-vous à notre newsletter</h3>
                    <p class="newsletter-description text-muted">Restez informé des dernières nouveautés et offres
                        exclusives.</p>
                </div>
                <div class="col-lg-6">
                    <form class="d-sm-flex justify-content-end align-items-center">
                        <div class="form-floating me-sm-3 mb-3 mb-sm-0 flex-grow-1">
                            <input type="email" class="form-control" id="newsletterEmail"
                                placeholder="Votre adresse email">
                            <label for="newsletterEmail">Votre adresse email</label>
                        </div>
                        <button type="submit" class="btn btn-primary newsletter-btn px-4 py-2">S'abonner</button>
                    </form>
                    <p class="text-muted small mt-2 text-sm-end">
                        En vous abonnant, vous acceptez notre <a href="#"
                            class="text-decoration-underline text-muted">Politique de Confidentialité</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>

    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript for scroll-triggered animations
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, {
                threshold: 0.2
            }); // Trigger when 20% of the element is visible

            document.querySelectorAll('.animate-on-scroll').forEach(element => {
                observer.observe(element);
            });
        });
    </script>
</body>

</html>
