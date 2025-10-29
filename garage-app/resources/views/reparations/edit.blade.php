<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier une réparation</title>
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
      box-shadow: inset 0 -1px 0 rgba(255,255,255,0.2);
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
      <div class="col-lg-8">
        <div class="mb-3">
          <a href="{{ route('reparations.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
        <div class="card border-0">
          <div class="card-header">
            <h3 class="fw-bold">Modifier la réparation</h3>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('reparations.update', $reparation->id) }}">
              @csrf
              @method('PUT')

              <div class="mb-3">
                <label class="form-label">Véhicule *</label>
                <select name="vehicule_id" class="form-select" required>
                  @foreach($vehicules as $v)
                    <option value="{{ $v->id }}" {{ $reparation->vehicule_id == $v->id ? 'selected' : '' }}>
                      {{ $v->immatriculation }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Technicien (facultatif)</label>
                <select name="technicien_id" class="form-select">
                  <option value="">-- Aucun --</option>
                  @foreach($techniciens as $t)
                    <option value="{{ $t->id }}" {{ $reparation->technicien_id == $t->id ? 'selected' : '' }}>
                      {{ $t->prenom }} {{ $t->nom }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Date *</label>
                <input type="date" name="date" class="form-control" value="{{ $reparation->date }}" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Durée (minutes)</label>
                <input type="number" name="duree_main_oeuvre" class="form-control" value="{{ $reparation->duree_main_oeuvre }}">
              </div>

              <div class="mb-3">
                <label class="form-label">Objet de la réparation *</label>
                <textarea name="objet_reparation" class="form-control" rows="4" required>{{ $reparation->objet_reparation }}</textarea>
              </div>

              <div class="mt-4">
                <button type="submit" class="btn btn-primary w-100 fw-bold">Modifier</button>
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
