<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter un véhicule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('{{ asset('images/logo.png') }}');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      z-index: -1;
      filter: brightness(1.1) contrast(1.05);
    }

    body {
      background-color: #f8f9fa;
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

    .card {
      backdrop-filter: blur(6px);
      background-color: rgba(255, 255, 255, 0.85);
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .card-header {
      background-color: #6c757d;
      color: white;
      text-align: center;
    }

    .form-control, .form-select {
      border-radius: 6px;
      transition: box-shadow 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
    }

    .btn-primary {
      background-color: #6c757d;
      border: none;
      transition: transform 0.2s ease;
    }

    .btn-primary:hover {
      transform: scale(1.02);
      background-color: #5a6268;
    }
  </style>
</head>
<body class="bg-light text-dark">

  <div class="container py-5 fade-in-up">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="mb-3">
          <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
        <div class="card border-0">
          <div class="card-header">
            <h3 class="fw-bold">Ajouter un véhicule</h3>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('vehicules.store') }}">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Immatriculation *</label>
                  <input type="text" name="immatriculation" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Marque *</label>
                  <input type="text" name="marque" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Modèle *</label>
                  <input type="text" name="modele" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Couleur</label>
                  <input type="text" name="couleur" class="form-control" placeholder="Ex : Rouge, Noir...">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Année</label>
                  <input type="number" name="annee" class="form-control" min="1900" max="{{ date('Y') }}">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Kilométrage</label>
                  <input type="number" name="kilometrage" class="form-control" placeholder="Ex : 85000">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Carrosserie</label>
                  <input type="text" name="carrosserie" class="form-control" placeholder="Ex : SUV, Berline...">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Énergie</label>
                  <select name="energie" class="form-select">
                    <option value="">-- Sélectionner --</option>
                    <option value="essence">Essence</option>
                    <option value="diesel">Diesel</option>
                    <option value="hybride">Hybride</option>
                    <option value="électrique">Électrique</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Boîte de vitesses</label>
                  <select name="boite" class="form-select">
                    <option value="">-- Sélectionner --</option>
                    <option value="manuelle">Manuelle</option>
                    <option value="automatique">Automatique</option>
                  </select>
                </div>
              </div>
              <div class="mt-4">
                <button type="submit" class="btn btn-primary w-100 fw-bold">Enregistrer</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
