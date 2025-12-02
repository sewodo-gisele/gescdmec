<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouvel Étudiant</title>

  <!-- ICONES -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .container {
      width: 100%;
      max-width: 800px;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      overflow: hidden;
    }

    .header {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      color: white;
      padding: 25px;
      text-align: center;
    }

    .header h1 {
      font-size: 24px;
      font-weight: 600;
    }

    .form-container {
      padding: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
      color: #333;
    }

    input, textarea {
      width: 100%;
      padding: 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    input:focus, textarea:focus {
      border-color: #2a5298;
      box-shadow: 0 0 3px rgba(42,82,152,0.3);
    }

    .row {
      display: flex;
      gap: 20px;
    }

    .col-6 {
      flex: 1;
    }

    .btn-group {
      margin-top: 30px;
      display: flex;
      justify-content: space-between;
    }

    .btn {
      padding: 13px 25px;
      border-radius: 8px;
      cursor: pointer;
      border: none;
      font-size: 15px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: 0.3s ease;
    }

    .btn-primary {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      color: #fff;
    }

    .btn-secondary {
      background: #6c757d;
      color: white;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }

    @media (max-width: 768px) {
      .row {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="header">
      <h1><i class="fas fa-user-graduate"></i> Nouvel Étudiant</h1>
    </div>

    <div class="form-container">
      <form action="{{ route('etudiant.store') }}" method="POST">
        @csrf

        <div class="row">
          <div class="col-6 form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}" required>
          </div>

          <div class="col-6 form-group">
            <label>Nom *</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required>
          </div>
        </div>

        <div class="row">
          <div class="col-6 form-group">
            <label>Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
          </div>

          <div class="col-6 form-group">
            <label>Téléphone</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
          </div>
        </div>

        <div class="row">
          <div class="col-6 form-group">
            <label>Date de Naissance</label>
            <input type="date" name="date_de_naissance" value="{{ old('date_de_naissance') }}">
          </div>
        </div>

        <div class="form-group">
          <label>Adresse</label>
          <textarea rows="3" name="adresse">{{ old('adresse') }}</textarea>
        </div>

        <div class="btn-group">
          <a href="{{ route('etudiant.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
          </a>

          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Enregistrer
          </button>
        </div>

      </form>
    </div>
  </div>

</body>
</html>
