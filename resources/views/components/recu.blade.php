<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reçu de Paiement - GESCADMAC</title>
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
      max-width: 500px;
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
    
    .receipt-container {
      padding: 30px;
    }
    
    .receipt-header {
      text-align: center;
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 2px solid #e9ecef;
    }
    
    .receipt-header h2 {
      color: #2a5298;
      font-size: 20px;
      margin-bottom: 5px;
    }
    
    .receipt-header p {
      color: #666;
      font-size: 14px;
    }
    
    .receipt-info {
      background: #f8f9fa;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 25px;
      border-left: 4px solid #28a745;
    }
    
    .info-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      padding-bottom: 12px;
      border-bottom: 1px solid #e9ecef;
    }
    
    .info-item:last-child {
      margin-bottom: 0;
      padding-bottom: 0;
      border-bottom: none;
    }
    
    .info-label {
      font-weight: 600;
      color: #333;
    }
    
    .info-value {
      color: #2a5298;
      font-weight: 500;
    }
    
    .amount-total {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 25px;
    }
    
    .amount-label {
      font-size: 14px;
      opacity: 0.9;
      margin-bottom: 5px;
    }
    
    .amount-value {
      font-size: 28px;
      font-weight: 700;
    }
    
    .receipt-details {
      margin-bottom: 25px;
    }
    
    .details-title {
      color: #333;
      font-weight: 600;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .details-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }
    
    .detail-item {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 6px;
    }
    
    .detail-label {
      font-size: 12px;
      color: #666;
      margin-bottom: 5px;
    }
    
    .detail-value {
      font-size: 14px;
      color: #333;
      font-weight: 500;
    }
    
    .action-buttons {
      display: flex;
      gap: 15px;
      margin-top: 30px;
    }
    
    .btn {
      flex: 1;
      padding: 14px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
    }
    
    .btn-primary {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      color: white;
    }
    
    .btn-success {
      background: linear-gradient(to right, #28a745, #20c997);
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
      background: #f8f9fa;
    }
    
    .receipt-status {
      display: inline-block;
      padding: 6px 12px;
      background: #d4edda;
      color: #155724;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      margin-top: 10px;
    }
    
    /* Styles pour les champs de formulaire intégrés */
    .editable-field {
      background: transparent;
      border: none;
      border-bottom: 1px dashed #2a5298;
      padding: 2px 4px;
      width: 100%;
      color: #2a5298;
      font-weight: 500;
      outline: none;
    }
    
    .editable-field:focus {
      background-color: rgba(42, 82, 152, 0.05);
      border-radius: 4px;
    }
    
    .editable-field::placeholder {
      color: #aaa;
      font-weight: normal;
    }
    
    .amount-input {
      background: transparent;
      border: none;
      color: white;
      font-size: 28px;
      font-weight: 700;
      text-align: center;
      width: 100%;
      outline: none;
    }
    
    .amount-input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }
    
    .form-section {
      margin-bottom: 20px;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 8px;
    }
    
    .form-title {
      color: #2a5298;
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    @media print {
      body {
        background: white !important;
      }
      
      .container {
        box-shadow: none !important;
        max-width: 100% !important;
      }
      
      .btn {
        display: none !important;
      }
      
      .editable-field {
        border: none !important;
      }
    }
    
    @media (max-width: 480px) {
      .container {
        max-width: 100%;
      }
      
      .receipt-container {
        padding: 20px;
      }
      
      .details-grid {
        grid-template-columns: 1fr;
      }
      
      .action-buttons {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <i class="fas fa-receipt"></i>
      <h1>Reçu de Paiement</h1>
      <p>Remplissez et générez votre reçu</p>
    </div>
    
    <div class="receipt-container">
      <div class="receipt-header">
        <h2>Paiement Confirmé</h2>
        <p>Votre transaction a été traitée avec succès</p>
        <div class="receipt-status">
          <i class="fas fa-check-circle"></i> PAYÉ
        </div>
      </div>
      
      <div class="form-section">
        <div class="form-title">
          <i class="fas fa-edit"></i>
          Informations de paiement
        </div>
        <div class="receipt-info">
          <div class="info-item">
            <span class="info-label">Référence:</span>
            <span class="info-value">
              <input type="text" class="editable-field" id="reference" placeholder="Ex: REC-2025-001">
            </span>
          </div>
          <div class="info-item">
            <span class="info-label">Date du paiement:</span>
            <span class="info-value">
              <input type="date" class="editable-field" id="date">
            </span>
          </div>
          <div class="info-item">
            <span class="info-label">Méthode de paiement:</span>
            <span class="info-value">
              <select class="editable-field" id="methode">
                <option value="">Sélectionnez</option>
                <option value="Carte de crédit">Carte de crédit</option>
                <option value="Carte de débit">Carte de débit</option>
                <option value="Virement bancaire">Virement bancaire</option>
                <option value="Mobile Money">Mobile Money</option>
                <option value="Espèces">Espèces</option>
              </select>
            </span>
          </div>
          <div class="info-item">
            <span class="info-label">Statut:</span>
            <span class="info-value" style="color: #28a745;">Complété</span>
          </div>
        </div>
      </div>
      
      <div class="amount-total">
        <div class="amount-label">Montant total payé</div>
        <div class="amount-value">
          <input type="text" class="amount-input" id="montant" placeholder="75.000 FCFA">
        </div>
      </div>
      
      <div class="form-section">
        <div class="form-title">
          <i class="fas fa-user"></i>
          Informations du client
        </div>
        <div class="details-grid">
          <div class="detail-item">
            <div class="detail-label">Nom complet</div>
            <div class="detail-value">
              <input type="text" class="editable-field" id="nom" placeholder="Afi Mensah">
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Email</div>
            <div class="detail-value">
              <input type="email" class="editable-field" id="email" placeholder="afi.mensah@gescadmac.edu">
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Téléphone</div>
            <div class="detail-value">
              <input type="tel" class="editable-field" id="telephone" placeholder="+228 90456345">
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Cours</div>
            <div class="detail-value">
              <select class="editable-field" id="cours">
                <option value="">Sélectionnez un cours</option>
                <option value="Allemand - Niveau A1">Allemand - Niveau A1</option>
                <option value="Allemand - Niveau A2">Allemand - Niveau A2</option>
                <option value="Allemand - Niveau B1">Allemand - Niveau B1</option>
                <option value="Anglais - Niveau A1">Anglais - Niveau A1</option>
                <option value="Anglais - Niveau A2">Anglais - Niveau A2</option>
                <option value="Anglais - Niveau B1">Anglais - Niveau B1</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      
      <div class="receipt-details">
        <div class="details-title">
          <i class="fas fa-info-circle"></i>
          Détails de la transaction
        </div>
        <div class="details-grid">
          <div class="detail-item">
            <div class="detail-label">Numéro de transaction</div>
            <div class="detail-value">
              <input type="text" class="editable-field" id="transaction" placeholder="TXN-789456123">
            </div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Derniers 4 chiffres</div>
            <div class="detail-value">•••• 3456</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Type de carte</div>
            <div class="detail-value">Visa</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Heure de traitement</div>
            <div class="detail-value">14:30:45</div>
          </div>
        </div>
      </div>

      <div class="action-buttons">
        <button class="btn btn-success" onclick="window.print()">
          <i class="fas fa-print"></i>
          Imprimer le reçu
        </button>
        <button class="btn btn-primary" onclick="genererRecu()">
          <i class="fas fa-file-alt"></i>
          Générer le reçu
        </button>
        <button class="btn btn-secondary" onclick="telechargerPDF()">
          <i class="fas fa-download"></i>
          Télécharger PDF
        </button>
      </div>
    </div>
    
    <div class="footer">
      &copy; 2023 GESCADMAC - Tous droits réservés
    </div>
  </div>

  <script>
    // Initialisation de la date actuelle
    document.addEventListener('DOMContentLoaded', function() {
      const aujourdhui = new Date();
      const dateInput = document.getElementById('date');
      dateInput.value = aujourdhui.toISOString().split('T')[0];
      
      // Générer une référence automatique
      const referenceInput = document.getElementById('reference');
      referenceInput.value = 'REC-' + aujourdhui.getFullYear() + '-' + 
                            (aujourdhui.getMonth() + 1).toString().padStart(2, '0') + 
                            aujourdhui.getDate().toString().padStart(2, '0') + '-' +
                            Math.floor(100 + Math.random() * 900);
      
      // Générer un numéro de transaction automatique
      const transactionInput = document.getElementById('transaction');
      transactionInput.value = 'TXN-' + Math.floor(100000000 + Math.random() * 900000000);
    });

    // Fonction pour générer le reçu (simulation)
    function genererRecu() {
      // Récupérer les valeurs des champs
      const nom = document.getElementById('nom').value;
      const email = document.getElementById('email').value;
      const telephone = document.getElementById('telephone').value;
      const cours = document.getElementById('cours').value;
      const montant = document.getElementById('montant').value;
      const reference = document.getElementById('reference').value;
      const methode = document.getElementById('methode').value;
      
      // Validation basique
      if (!nom || !email || !telephone || !cours || !montant || !reference || !methode) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
      }
      
      // Simuler la génération du reçu
      alert('Reçu généré avec succès! Vous pouvez maintenant l\'imprimer ou le télécharger.');
      
      // Animation de confirmation
      const elements = document.querySelectorAll('.receipt-info, .amount-total, .receipt-details');
      elements.forEach((element, index) => {
        element.style.transition = 'all 0.5s ease';
        element.style.transform = 'scale(1.02)';
        
        setTimeout(() => {
          element.style.transform = 'scale(1)';
        }, 300);
      });
    }

    // Fonction pour simuler le téléchargement du PDF
    function telechargerPDF() {
      // Validation avant téléchargement
      const nom = document.getElementById('nom').value;
      const montant = document.getElementById('montant').value;
      
      if (!nom || !montant) {
        alert('Veuillez remplir au moins le nom et le montant avant de télécharger');
        return;
      }
      
      alert('Téléchargement du reçu en format PDF...');
      // Ici vous intégreriez votre logique de génération PDF
    }

    // Animation d'apparition
    document.addEventListener('DOMContentLoaded', function() {
      const elements = document.querySelectorAll('.receipt-info, .amount-total, .receipt-details');
      elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
          element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
          element.style.opacity = '1';
          element.style.transform = 'translateY(0)';
        }, index * 200);
      });
    });

    // Style d'impression amélioré
    window.addEventListener('beforeprint', function() {
      document.body.style.background = 'white';
      
      // Masquer les bordures des champs en mode impression
      const editableFields = document.querySelectorAll('.editable-field');
      editableFields.forEach(field => {
        field.style.border = 'none';
        field.style.background = 'transparent';
      });
    });
  </script>
</body>
</html>