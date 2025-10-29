<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>J-Tech Garage - Accueil</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('{{ asset('images/garage.jpg') }}');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      background-color: rgba(0, 0, 0, 0.6);
      background-blend-mode: darken;
      z-index: -1;
    }

    body {
      background-color: #1C1C1C;
    }

    .fade-in-up {
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1.2s ease-out forwards;
      animation-delay: 1.2s;
    }

    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background-size: cover;
      background-position: center;
      color: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(255, 111, 0, 0.3);
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 0.5rem 1rem rgba(255, 111, 0, 0.4);
    }

    .card-overlay {
      background-color: rgba(0, 0, 0, 0.55);
      padding: 2rem;
      height: 100%;
    }

    .services-wrapper,
    .why-wrapper {
      background-color: rgba(28, 28, 28, 0.95);
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 0 20px rgba(255, 111, 0, 0.1);
    }

    .navbar-dark .navbar-nav .nav-link {
      color: white;
    }

    .navbar-dark .navbar-nav .nav-link:hover {
      color: #FF8C42;
      text-decoration: underline;
    }

    h1, h2, h5 {
      color: #FF6F00;
    }

    footer {
      background-color: #1C1C1C;
      color: #FF6F00;
    }

    .dropdown-menu-dark {
      background-color: #2A2A2A;
    }

    .dropdown-item:hover {
      background-color: #FF6F00;
      color: white;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100 overflow-x-hidden">

  <!-- Barre de navigation noire -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark bg-opacity-75">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
        <img src="{{ asset('images/logo.png') }}" alt="J-Tech Garage" width="40" height="40" class="me-2">
        <span class="text-white fw-bold">J-Tech Garage</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="menuGarage" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Menu
            </a>
            <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="menuGarage">
              <li><a class="dropdown-item" href="{{ route('vehicules.index') }}">Véhicules</a></li>
              <li><a class="dropdown-item" href="{{ route('techniciens.index') }}">Techniciens</a></li>
              <li><a class="dropdown-item" href="{{ route('reparations.index') }}">Réparations</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav><br>

  <!-- Accroche -->
  <section class="text-center text-white py-4 fade-in-up">
    <h1 class="display-4 fw-bold">Bienvenue chez J-Tech Garage</h1>
    <p class="lead"><b>L’innovation au service de votre véhicule. Expertise, rapidité et transparence.</b></p>
  </section><br><br>

  <!-- Section Nos Services -->
  <main class="flex-grow-1 d-flex align-items-center">
    <div class="container text-center py-5 fade-in-up services-wrapper">
      <h2 class="mb-5 display-5 fw-semibold">NOS SERVICES</h2>
      <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
          <div class="card h-100" style="background-image: url('{{ asset('images/accueil3.jpg') }}');">
            <div class="card-overlay d-flex flex-column justify-content-center">
              <h5 class="card-title fs-4">Entretien & Vidange</h5>
              <p class="card-text">Service rapide pour garder vos véhicules en parfait état.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100" style="background-image: url('{{ asset('images/Image.jpg') }}');">
            <div class="card-overlay d-flex flex-column justify-content-center">
              <h5 class="card-title fs-4">Diagnostic électronique</h5>
              <p class="card-text">Analyse complète avec outils modernes pour détecter les pannes.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card h-100" style="background-image: url('{{ asset('images/reparation.jpg') }}');">
            <div class="card-overlay d-flex flex-column justify-content-center">
              <h5 class="card-title fs-4">Réparation mécanique</h5>
              <p class="card-text">Interventions sur moteurs, freins, suspensions et plus encore.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main><br><br>

  <!-- Section Pourquoi nous choisir -->
  <section class="container text-white py-5 fade-in-up why-wrapper mt-4">
    <h2 class="mb-4 fw-semibold text-center">Pourquoi nous choisir ?</h2>
    <div class="row text-start">
      <div class="col-md-4 mb-3">
        <h5 class="fw-bold">Expertise certifiée</h5>
        <p>Nos techniciens sont formés aux dernières technologies automobiles.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5 class="fw-bold">Intervention rapide</h5>
        <p>Prise en charge immédiate et délais maîtrisés pour chaque réparation.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h5 class="fw-bold">Transparence totale</h5>
        <p>Devis clair, suivi en ligne, et communication constante avec nos clients.</p>
      </div>
    </div>
  </section><br><br>

  <!-- Section WhatsApp -->
  <section class="text-center py-5 fade-in-up">
    <h2 class="fw-semibold text-white mb-4">Besoin d’un conseil ou d’un devis ?</h2>
    <a href="https://wa.me/22870360181" target="_blank" class="btn btn-success fw-bold px-4 py-2">
      Contactez-nous sur WhatsApp
    </a>
  </section>

  <!-- Footer -->
  <footer class="text-center py-3 mt-auto">
    &copy; {{ date('Y') }} J-Tech Garage. Tous droits réservés.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
