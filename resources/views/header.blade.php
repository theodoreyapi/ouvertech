 <header class="navbar navbar-expand-lg bg-light custom-navbar py-3 sticky-top">
     <div class="container-fluid container-xxl">
         <a class="navbar-brand logo-text" href="#"><img src="{{ URL::asset('logo.png') }}" alt=""
                 height="50"></a>
         <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
             aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
             <span class="navbar-toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
             <ul class="navbar-nav">
                 <li class="nav-item">
                     <a class="nav-link" href="{{ url('/') }}">Accueil</a>
                 </li>
                 <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                         data-bs-toggle="dropdown" aria-expanded="false">
                         Nos pôles
                     </a>
                     <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                         <li class="dropdown-header">Transformation digitale</li>
                         <li><a class="dropdown-item" href="{{ url('audit') }}">Audit des SI</a></li>
                         <li><a class="dropdown-item" href="{{ url('conseil') }}">Conseil en stratégie</a></li>
                         <li><a class="dropdown-item" href="{{ url('architecture') }}">Architecture des SI</a></li>
                         <li><a class="dropdown-item" href="{{ url('cloud') }}">Cloud</a></li>
                         <li><a class="dropdown-item" href="{{ url('cyber') }}">Cybersécurité</a></li>
                         <li><a class="dropdown-item" href="{{ url('data') }}">Data et IA</a></li>
                         <li><a class="dropdown-item" href="{{ url('development') }}">Développement Web </a></li>
                         <li><a class="dropdown-item" href="{{ url('devsec') }}">DevSecOps</a></li>
                         <li>
                             <hr class="dropdown-divider">
                         </li>
                         <li class="dropdown-header">Gestion des entreprises</li>
                         <li><a class="dropdown-item" href="{{ url('gestion-conseil') }}">Conseil Juridique</a></li>
                         <li><a class="dropdown-item" href="{{ url('gestion-fiscalite') }}">Fiscalité</a></li>
                         <li><a class="dropdown-item" href="{{ url('gestion-comptabilite') }}">Comptabilité</a></li>
                         <li><a class="dropdown-item" href="{{ url('gestion-audit') }}">Audit</a></li>
                     </ul>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="{{ url('carriere') }}">Votre Carrière</a>
                 </li>
                 <li class="nav-item dropdown">
                     <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                         data-bs-toggle="dropdown" aria-expanded="false">
                         Nos Formations
                     </a>
                     <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                         <li><a class="dropdown-item" href="{{ url('nos-cloud') }}">Cloud</a></li>
                         <li><a class="dropdown-item" href="{{ url('nos-ia') }}">Intelligence artificielle</a></li>
                     </ul>
                 </li>
                 <li class="nav-item ms-lg-3">
                     <a class="btn btn-primary custom-btn" href="{{ url('contact') }}">Contact</a>
                 </li>
             </ul>
         </div>
     </div>
 </header>
