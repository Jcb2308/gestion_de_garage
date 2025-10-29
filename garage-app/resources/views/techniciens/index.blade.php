<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des techniciens</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('{{ asset('images/technicien.avif') }}');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      z-index: -1;
      filter: brightness(1.1) contrast(1.05);
    }

    body {
      background-color: #1C1C1C;
    }

    .fade-in-up {
      opacity: 0;
      transform: translateY(30px);
      animation: fadeUp 1s ease-out forwards;
      animation-delay: 0.6s;
    }

    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .table-responsive {
      background: rgba(255, 255, 255, 0.85);
      border-radius: 8px;
      padding: 1rem;
      backdrop-filter: blur(4px);
    }

    table thead {
      background-color: #2A2A2A;
      color: #FF6F00;
    }

    table tbody tr:hover {
      background-color: #f0f8ff;
      transition: background-color 0.3s ease;
    }

    .btn-sm:hover {
      transform: scale(1.05);
      transition: transform 0.2s ease;
    }

    .btn-success {
      background-color: #FF6F00;
      border: none;
      transition: transform 0.2s ease;
    }

    .btn-success:hover {
      transform: scale(1.03);
      background-color: #FF8C42;
    }

    .btn-outline-secondary:hover {
      background-color: #f8f9fa;
    }

    footer {
      background-color: #1C1C1C;
      color: #FF6F00;
    }

    .navbar-light {
      background-color: rgba(28, 28, 28, 0.9) !important;
    }

    .navbar-light .navbar-nav .nav-link {
      color: white;
    }

    .navbar-light .navbar-nav .nav-link:hover {
      color: #FF8C42;
      text-decoration: underline;
    }

    h1 {
      color: #FF6F00;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  <!-- Navbar avec logo -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light bg-opacity-75">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
        <img src="{{ asset('images/logo.png') }}" alt="J-Tech Garage" width="40" height="40" class="me-2">
        <span class="text-white fw-bold">J-Tech Garage</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('vehicules.index') }}">Véhicules</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('reparations.index') }}">Réparations</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenu principal -->
  <main class="flex-grow-1">
    <div class="container py-5 fade-in-up">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des techniciens</h1>
        <a href="{{ route('techniciens.create') }}" class="btn btn-success">Ajouter un technicien</a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm">
          <thead>
            <tr>
              <th>Prénom</th>
              <th>Nom</th>
              <th>Spécialité</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($techniciens as $t)
              <tr>
                <td>{{ $t->prenom }}</td>
                <td>{{ $t->nom }}</td>
                <td>{{ $t->specialite ?? '—' }}</td>
                <td>
                  <div class="d-flex gap-2">
                    <a href="{{ route('techniciens.edit', $t->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                    <form method="POST" action="{{ route('techniciens.destroy', $t->id) }}" onsubmit="return confirm('Supprimer ce technicien ?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-4">
        <a href="{{ url('/') }}" class="btn btn-outline-secondary">Retour à l’accueil</a>
      </div>
    </div>
  </main>

  <!-- Footer collé en bas -->
  <footer class="text-center py-3 mt-auto">
    &copy; {{ date('Y') }} J-Tech Garage. Tous droits réservés.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
