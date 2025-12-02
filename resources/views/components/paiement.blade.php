<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paiement - GESCADMAC</title>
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
      max-width: 450px;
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
    
    .form-group input {
      width: 100%;
      padding: 14px 15px 14px 45px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: all 0.3s;
    }
    
    .form-group input:focus {
      outline: none;
      border-color: #2a5298;
      box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
    }
    
    .form-group input::placeholder {
      color: #aaa;
    }
    
    .card-icons {
      display: flex;
      gap: 10px;
      margin-top: 10px;
      justify-content: center;
    }
    
    .card-icon {
      width: 50px;
      height: 30px;
      background: #f8f9fa;
      border: 1px solid #e9ecef;
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-size: 18px;
    }
    
    .card-details {
      display: flex;
      gap: 15px;
    }
    
    .card-details .form-group {
      flex: 1;
    }
    
    .amount-info {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border-left: 4px solid #2a5298;
    }
    
    .amount-info h4 {
      color: #2a5298;
      margin-bottom: 8px;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .amount-info p {
      color: #333;
      font-size: 18px;
      font-weight: 600;
    }
    
    .submit-btn {
      width: 100%;
      padding: 15px;
      background: linear-gradient(to right, #1e3c72, #2a5298);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      text-decoration: none;
    }
    
    .submit-btn:hover {
      background: linear-gradient(to right, #2a5298, #1e3c72);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .submit-btn:active {
      transform: translateY(0);
    }
    
    .footer {
      text-align: center;
      padding: 20px;
      color: #666;
      font-size: 14px;
      border-top: 1px solid #eee;
    }
    
    .security-note {
      text-align: center;
      margin-top: 15px;
      font-size: 12px;
      color: #666;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
    }
    
    @media (max-width: 480px) {
      .container {
        max-width: 100%;
      }
      
      .form-container {
        padding: 20px;
      }
      
      .card-details {
        flex-direction: column;
        gap: 0;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <i class="fas fa-credit-card"></i>
      <h1>Paiement Sécurisé</h1>
      <p>Finalisez votre inscription en toute sécurité</p>
    </div>
    
    <div class="form-container">
      <div class="amount-info">
        <h4><i class="fas fa-receipt"></i> Montant à payer</h4>
        <p>75.000 FCFA</p>
      </div>
      
      <form action="" method="POST">
    @csrf

    <input type="hidden" name="etudiant_id" value="#">

    <div>
        <label>Méthode de paiement</label>
        <select name="methode" required>
            <option value="Carte bancaire">Carte bancaire</option>
            <option value="Mobile Money">Mobile Money</option>
            <option value="Espèces">Espèces</option>
        </select>
    </div>

    <div>
        <label>Montant</label>
        <input type="number" name="montant" required>
    </div>

    <button type="submit">Payer maintenant</button>
</form>


  <script>
    // Formatage automatique du numéro de carte
    document.getElementById('card-number').addEventListener('input', function(e) {
      let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
      let formattedValue = value.match(/.{1,4}/g)?.join(' ');
      e.target.value = formattedValue || value;
    });

    // Formatage automatique de la date d'expiration
    document.getElementById('expiry').addEventListener('input', function(e) {
      let value = e.target.value.replace(/\//g, '').replace(/[^0-9]/gi, '');
      if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
      }
      e.target.value = value;
    });

    // Validation du CVV (3 ou 4 chiffres)
    document.getElementById('cvv').addEventListener('input', function(e) {
      e.target.value = e.target.value.replace(/[^0-9]/gi, '').substring(0, 4);
    });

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