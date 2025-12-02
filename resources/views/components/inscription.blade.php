<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - GESCADMAC</title>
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
    
    .header p {
      font-size: 14px;
      opacity: 0.9;
    }
    
    .form-container {
      padding: 30px;
    }
    
    .form-group {
      margin-bottom: 20px;
      position: relative;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #333;
      font-size: 14px;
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
      z-index: 1;
    }
    
    .form-group input, 
    .form-group select {
      width: 100%;
      padding: 14px 15px 14px 45px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: all 0.3s;
    }
    
    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: #2a5298;
      box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
    }
    
    .form-group input::placeholder {
      color: #aaa;
    }
    
    select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 15px center;
      background-size: 16px;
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
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-top: 30px;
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
    
    .btn:active {
      transform: translateY(0);
    }
    
    .footer {
      text-align: center;
      padding: 20px;
      color: #666;
      font-size: 14px;
      border-top: 1px solid #eee;
    }
    
    .form-note {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      margin-top: 20px;
      border-left: 4px solid #2a5298;
    }
    
    .form-note h4 {
      color: #2a5298;
      margin-bottom: 8px;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .form-note p {
      color: #666;
      font-size: 13px;
      line-height: 1.5;
    }
    
    @media (max-width: 768px) {
      .row {
        flex-direction: column;
        gap: 0;
      }
      
      .btn-group {
        flex-direction: column;
      }
      
      .btn {
        justify-content: center;
      }
    }
    
    @media (max-width: 480px) {
      .container {
        max-width: 100%;
      }
      
      .form-container {
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="header">
      <i class="fas fa-user-plus"></i>
      <h1>Inscription Étudiante</h1>
      <p>Rejoignez notre centre de formation linguistique</p>
    </div>
    
    <div class="form-container">
      <form action="{{ route('inscription.store') }}" method="POST">
        @csrf
        
        <div class="row">
          <div class="form-group col-6">
            <label for="name">Nom complet</label>
            <div class="input-with-icon">
              <i class="fas fa-user"></i>
              <input type="text" id="name" name="nom" placeholder="Entrez votre nom complet" required>
            </div>
          </div>

          <div class="form-group col-6">
            <label for="email">Adresse email</label>
            <div class="input-with-icon">
              <i class="fas fa-envelope"></i>
              <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="form-group col-6">
            <label for="phone">Téléphone</label>
            <div class="input-with-icon">
              <i class="fas fa-phone"></i>
              <input type="text" id="phone" name="phone" placeholder="Votre numéro de téléphone" required>
            </div>
          </div>

          <div class="form-group col-6">
            <label for="address">Adresse</label>
            <div class="input-with-icon">
              <i class="fas fa-map-marker-alt"></i>
              <input type="text" id="address" name="adresse" placeholder="Votre adresse complète" required>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="form-group col-6">
            <label for="birthdate">Date de naissance</label>
            <div class="input-with-icon">
              <!-- <i class="fas fa-calendar-alt"></i> -->
              <input type="date" id="birthdate" name="date_de_naissance" required>
            </div>
          </div>

          <div class="form-group col-6">
            <label for="course">Cours choisir</label>
            <div class="input-with-icon">
              <i class="fas fa-book"></i>
              <select id="course" name="cours" required>
                <option value="">-- Sélectionnez un cours --</option>
                <option value="Francais">Français</option>
                <option value="anglais">Anglais</option>
                <option value="allemand">Allemand</option>
                <option value="spagnole">Espagnol</option>
                <option value="chinoir">Chinois</option>
                <option value="chinoir">Chinois</option>
                <option value="crec">Grec</option>
              </select>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="form-group col-6">
            <label for="level">Niveau de langue</label>
            <div class="input-with-icon">
              <i class="fas fa-chart-line"></i>
              <select id="level" name="niveaux" required>
                <option value="">-- Sélectionnez le niveau --</option>
                <option value="A1">Niveau A1 </option>
                <option value="A2">Niveau A2</option>
                <option value="B1">Niveau B1</option>
                <option value="B2">Niveau B2</option>
              </select>
            </div>
          </div>
          
          
          <!-- <div class="form-group col-6">
            <label for="schedule">Horaire préféré</label>
            <div class="input-with-icon">
              <i class="fas fa-clock"></i>
              <select id="schedule" name="horaire">
                <option value="">-- Choisir un horaire --</option>
                <option value="matin">Matin (8h-12h)</option>
                <option value="apres-midi">Après-midi (14h-18h)</option>
                <option value="soir">Soir (18h-21h)</option>
              </select>
            </div>
          </div>
        </div>

        <div class="form-note">
          <h4><i class="fas fa-info-circle"></i> Information importante</h4>
          <p>Votre inscription sera confirmée par email dans les 24 heures. Veuillez vous assurer que toutes les informations fournies sont correctes.</p>
        </div> -->

        <div class="btn-group">
          <button type="reset" class="btn btn-secondary">
            <!-- <i class="fas fa-times"></i> -->
            Annuler
          </button>
          <button type="submit" class="btn btn-primary">
            <!-- <i class="fas fa-paper-plane"></i> -->
            Soumettre l'inscription
          </button>
        </div>
      </form>
    </div>
    
    <div class="footer">
      &copy; 2023 GESCADMAC - Tous droits réservés
    </div>
  </div>

  <script>
    // Définir la date maximale pour la date de naissance (au moins 16 ans)
    const birthdateInput = document.getElementById('birthdate');
    const today = new Date();
    const maxDate = new Date(today.getFullYear() - 16, today.getMonth(), today.getDate());
    birthdateInput.max = maxDate.toISOString().split('T')[0];
    
    // Animation au chargement
    document.addEventListener('DOMContentLoaded', function() {
      const formGroups = document.querySelectorAll('.form-group');
      formGroups.forEach((group, index) => {
        group.style.opacity = '0';
        group.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
          group.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
          group.style.opacity = '1';
          group.style.transform = 'translateY(0)';
        }, index * 100);
      });
    });
  </script>
</body>
</html>
