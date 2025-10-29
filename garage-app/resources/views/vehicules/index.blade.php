<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des véhicules</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('{{ asset('images/voiture.jpg') }}');
      background-size: cover;
      background-position: center;
      opacity: 1;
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

    h1 {
      color: #FF6F00;
    }

    .navbar-light .navbar-nav .nav-link {
      color: white;
    }

    .navbar-light .navbar-nav .nav-link:hover {
      color: #FF8C42;
      text-decoration: underline;
    }

    .navbar-light {
      background-color: rgba(28, 28, 28, 0.9) !important;
    }

    .table thead {
      background-color: #2A2A2A;
      color: #FF6F00;
    }

    .table tbody tr:hover {
      background-color: #f8f9fa;
    }

    footer {
      background-color: #1C1C1C;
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
          <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('techniciens.index') }}">Techniciens</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('reparations.index') }}">Réparations</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenu principal -->
  <main class="flex-grow-1">
    <div class="container py-5 fade-in-up">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des véhicules</h1>
        <a href="{{ route('vehicules.create') }}" class="btn btn-warning text-dark fw-semibold">Ajouter un véhicule</a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm">
          <thead>
            <tr>
              <th>Immatriculation</th>
              <th>Marque</th>
              <th>Modèle</th>
              <th>Couleur</th>
              <th>Année</th>
              <th>Kilometrage</th>
              <th>Carrosserie</th>
              <th>Energie</th>
              <th>Boite</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($vehicules as $v)
              <tr>
                <td>{{ $v->immatriculation }}</td>
                <td>{{ $v->marque }}</td>
                <td>{{ $v->modele }}</td>
                <td>{{ $v->couleur }}</td>
                <td>{{ $v->annee }}</td>
                <td>{{ $v->kilometrage }}</td>
                <td>{{ $v->carrosserie }}</td>
                <td>{{ $v->energie }}</td>
                <td>{{ $v->boite }}</td>
                <td>
                  <div class="d-flex gap-2">
                    <a href="{{ route('vehicules.edit', $v->id) }}" class="btn btn-sm btn-primary">Modifier</a>
                    <form method="POST" action="{{ route('vehicules.destroy', $v->id) }}" onsubmit="return confirm('Supprimer ce véhicule ?')">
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
    </div>
  </main>

  <!-- Footer collé en bas -->
  <footer class="text-center py-3 mt-auto">
    &copy; {{ date('Y') }} J-Tech Garage. Tous droits réservés.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body> 
</html>
