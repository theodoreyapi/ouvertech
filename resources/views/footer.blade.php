    <footer class="footer-section py-5">
        <div class="container container-xxl">
            <div class="row mb-5 pb-4 border-bottom">
                <div class="col-6 col-md-4 col-lg-2 mb-4 mb-lg-0">
                    <h5 class="footer-col-title mb-3">Ouvertech</h5>
                    Nous accompagnons les entreprises dans leur transformation par l’innovation et l’expertise.
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4 mb-lg-0">
                    <h5 class="footer-col-title mb-3">Formations</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('nos-cloud') }}" class="footer-link">Cloud Computing</a></li>
                        <li><a href="{{ url('nos-ia') }}" class="footer-link">Intelligence Artificielle</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4 mb-lg-0">
                    <h5 class="footer-col-title mb-3">Expertises</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('audit') }}" class="footer-link">Audit des systèmes d’information</a></li>
                        <li><a href="{{ url('conseil') }}" class="footer-link">Conseil en transformation digitale</a>
                        </li>
                        <li><a href="{{ url('architecture') }}" class="footer-link">Architecture des systèmes
                                d’information</a></li>
                        <li><a href="{{ url('cloud') }}" class="footer-link">Conception de solutions cloud</a></li>
                        <li><a href="{{ url('cyber') }}" class="footer-link">Sécurité des systèmes d’information</a>
                        </li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4 mb-lg-0">
                    <ul class="list-unstyled">
                        <li><a href="{{ url('data') }}" class="footer-link">Conception de solutions basées sur
                                l’intelligence
                                artificielle</a></li>
                        <li><a href="{{ url('development') }}" class="footer-link">Développement web</a></li>
                        <li><a href="{{ url('devsec') }}" class="footer-link">DevSecOps</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h5 class="footer-col-title mb-3">Gestion des entreprises</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('gestion-conseil') }}" class="footer-link">Conseil juridique</a></li>
                        <li><a href="{{ url('gestion-fiscalite') }}" class="footer-link">Fiscalité</a></li>
                        <li><a href="{{ url('gestion-audit') }}" class="footer-link">Audit</a></li>
                        <li><a href="{{ url('gestion-comptabilite') }}" class="footer-link">Comptabilité</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <h5 class="footer-col-title mb-3">Contact</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> 122, rue j115, Cocody Vallon</p>
                    <p><i class="fas fa-phone me-2"></i> +225 07 68 48 94 61, +225 07 10 92 38 69</p>
                    <p><i class="fas fa-envelope me-2"></i> contacts@ouvertech.net</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-linkedin fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter-square fa-2x"></i></a>
                    </div>
                </div>
            </div>
            <div class="row align-items-center mt-4">
                <div class="col-md-6 text-center text-md-start">
                    <span class="footer-logo-text"><img src="{{ URL::asset('logo-white.png') }}" alt=""
                            height="50"></span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="copyright-text mb-0">&copy; {{ date('Y') }} <a href="#">Ouvertech</a>. Tous droits réservés.
                        Par <a href="https://www.aptiotech.com" target="_blank">AptioTech</a>.</p>
                </div>
            </div>
        </div>
    </footer>
