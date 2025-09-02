<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrière - Ouvertech</title>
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

    <main>
        <section class="page-hero animate-on-scroll">
            <div class="container container-xxl">
                <h1 class="display-4 animate-on-scroll animate-delay-1">Rejoignez-nous</h1>
                <p class="lead text-muted animate-on-scroll animate-delay-2">Construisez votre carrière dans un
                    environnement stimulant et innovant.</p>
            </div>
        </section>

        <section class="page-content bg-white animate-on-scroll">
            <div class="container container-xxl">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="fw-bold mb-4 text-center animate-on-scroll animate-delay-1">Candidature spontanée
                        </h2>
                        <p class="text-muted mb-5 text-center animate-on-scroll animate-delay-2">
                            Vous souhaitez rejoindre notre équipe mais ne trouvez pas de poste qui correspond à votre
                            profil ? Envoyez-nous votre candidature spontanée et nous l'étudierons avec attention.
                        </p>
                        <form action="#" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3 animate-on-scroll animate-delay-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nom et Prénom</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Votre nom" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Adresse Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="votre.email@exemple.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        placeholder="+225 xx xx xx xx xx" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="position" class="form-label">Poste souhaité (facultatif)</label>
                                    <input type="text" class="form-control" id="position" name="position"
                                        placeholder="Ex: Développeur Cloud, Consultant SI">
                                </div>
                                <div class="col-12">
                                    <label for="motivation" class="form-label">Lettre de motivation (facultatif)</label>
                                    <textarea class="form-control" id="motivation" name="motivation" rows="5"
                                        placeholder="Parlez-nous de vos motivations"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="cv" class="form-label">Télécharger votre CV</label>
                                    <input class="form-control" type="file" id="cv" name="cv" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="coverLetter" class="form-label">Télécharger votre lettre de motivation
                                        (si un fichier séparé)</label>
                                    <input class="form-control" type="file" id="coverLetter" name="coverLetter">
                                </div>
                            </div>
                            <div class="d-grid gap-2 col-md-4 mx-auto mt-5 animate-on-scroll">
                                <button type="submit" class="btn btn-primary custom-btn">Envoyer ma
                                    candidature</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-section text-white py-5 animate-on-scroll"
            style="background-image: url('contacts.png'); background-size: cover; background-position: center;">
            <div class="container container-xxl">
                <div class="row justify-content-start">
                    <div class="col-lg-6 col-md-8">
                        <h2 class="display-5 contact-title mb-4">Veuillez nous contacter pour plus d’information sur nos
                            prestations</h2>
                        <p class="lead contact-subtitle mb-5">
                            Notre équipe est prête à répondre à toutes vos questions et à vous accompagner dans vos
                            projets.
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
