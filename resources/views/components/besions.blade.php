<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Besoin Étudiant - GESCADMAC</title>

  <!-- Google Font + FontAwesome -->
  <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@300;400;500;600&display=swap" rel="stylesheet">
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
      max-width: 900px;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }

    .header {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      color: white;
      padding: 30px 20px;
      text-align: center;
    }

    .header i {
      font-size: 40px;
      margin-bottom: 15px;
      display: block;
    }

    .header h1 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .form-container {
      padding: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      font-size: 14px;
      font-weight: 500;
      color: #333;
      margin-bottom: 8px;
      display: block;
    }

    .input-with-icon {
      position: relative;
    }

    .input-with-icon i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #666;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 14px 15px 14px 45px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: all 0.3s;
    }

    .form-group textarea {
      padding-left: 45px;
      resize: none;
      height: 120px;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
      border-color: #2a5298;
      box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
      outline: none;
    }

    .row {
      display: flex;
      gap: 20px;
      margin-bottom: 10px;
    }

    .col-6 {
      flex: 1;
    }

    .btn-group {
      margin-top: 25px;
      display: flex;
      justify-content: flex-end;
      gap: 15px;
    }

    .btn {
      padding: 14px 30px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-primary {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      color: white;
    }

    .btn-secondary {
      background: #6c757d;
      color: white;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .footer {
      text-align: center;
      padding: 20px;
      color: #666;
      font-size: 14px;
      border-top: 1px solid #eee;
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="header">
      <i class="fas fa-clipboard-list"></i>
      <h1>Besoin de l'étudiant</h1>
      <p>Enregistrer un besoin administratif ou pédagogique</p>
    </div>

    <div class="form-container">
      <form action="" method="POST">
        @csrf

        <div class="row">
          <div class="form-group col-6">
            <label>Nom de l’étudiant</label>
            <div class="input-with-icon">
              <i class="fas fa-user"></i>
              <input type="text" name="nom_etudiant" placeholder="Nom complet" required>
            </div>
          </div>

          <div class="form-group col-6">
            <label>Type de besoin</label>
            <div class="input-with-icon">
              <i class="fas fa-list"></i>
              <select name="type_besoin" required>
                <option value="">Sélectionner...</option>
                <option value="Matériel">Matériel</option>
                <option value="Pédagogique">Pédagogique</option>
                <option value="Administratif">Administratif</option>
                <option value="Autre">Autre</option>
              </select>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label>Description du besoin</label>
          <div class="input-with-icon">
            <i class="fas fa-comment-dots"></i>
            <textarea name="description" placeholder="Décrivez le besoin..." required></textarea>
          </div>
        </div>

        <div class="form-group col-6">
          <label>Niveau d’urgence</label>
          <div class="input-with-icon">
            <i class="fas fa-exclamation-triangle"></i>
            <select name="urgence" required>
              <option value="">Sélectionner...</option>
              <option value="Faible">Faible</option>
              <option value="Moyenne">Moyenne</option>
              <option value="Élevée">Élevée</option>
              <option value="Critique">Critique</option>
            </select>
          </div>
        </div>

        <div class="btn-group">
          <button type="reset" class="btn btn-secondary">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer le besoin</button>
        </div>

      </form>
    </div>

    <div class="footer">
      &copy; 2025 GESCADMAC - Tous droits réservés
    </div>
  </div>

</body>
</html>
