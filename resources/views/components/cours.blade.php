<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des Cours - GESCADMAC</title>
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
      padding: 20px;
    }
    
    .container {
      width: 100%;
      max-width: 1200px;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      margin: 0 auto;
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
    
    .content {
      padding: 30px;
    }
    
    .section {
      margin-bottom: 40px;
    }
    
    .section-header {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 2px solid #e9ecef;
    }
    
    .section-header i {
      color: #2a5298;
      font-size: 20px;
    }
    
    .section-header h2 {
      color: #333;
      font-size: 20px;
      font-weight: 600;
    }
    
    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 20px;
    }
    
    .form-group {
      margin-bottom: 20px;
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
    
    select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 15px center;
      background-size: 16px;
    }
    
    .submit-btn {
      padding: 14px 30px;
      background: linear-gradient(to right, #1e3c72, #2a5298);
      color: white;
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
    
    .submit-btn:hover {
      background: linear-gradient(to right, #2a5298, #1e3c72);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    th, td {
      padding: 16px;
      text-align: left;
      border-bottom: 1px solid #e9ecef;
    }
    
    th {
      background: #f8f9fa;
      color: #2a5298;
      font-weight: 600;
      font-size: 14px;
    }
    
    tr:hover {
      background: #f8f9fa;
    }
    
    .course-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(42, 82, 152, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #2a5298;
      font-size: 18px;
    }
    
    .actions {
      display: flex;
      gap: 8px;
    }
    
    .btn {
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      gap: 5px;
    }
    
    .btn-edit {
      background: rgba(255, 193, 7, 0.1);
      color: #e6a700;
      border: 1px solid rgba(255, 193, 7, 0.3);
    }
    
    .btn-delete {
      background: rgba(220, 53, 69, 0.1);
      color: #dc3545;
      border: 1px solid rgba(220, 53, 69, 0.3);
    }
    
    .btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .level-badge {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }
    
    .level-a1 {
      background: #ffeaea;
      color: #dc3545;
    }
    
    .level-a2 {
      background: #fff3cd;
      color: #856404;
    }
    
    .level-b1 {
      background: #d4edda;
      color: #155724;
    }
    
    .level-b2 {
      background: #cce7ff;
      color: #004085;
    }
    
    .footer {
      text-align: center;
      padding: 20px;
      color: #666;
      font-size: 14px;
      border-top: 1px solid #eee;
      background: #f8f9fa;
    }
    
    .stats-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
      border-left: 4px solid #2a5298;
    }
    
    .stat-number {
      font-size: 28px;
      font-weight: 700;
      color: #2a5298;
      margin-bottom: 5px;
    }
    
    .stat-label {
      font-size: 14px;
      color: #666;
    }
    
    @media (max-width: 768px) {
      .content {
        padding: 20px;
      }
      
      table {
        display: block;
        overflow-x: auto;
      }
      
      .actions {
        flex-direction: column;
      }
      
      .form-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <i class="fas fa-book-open"></i>
      <h1>Gestion des Cours</h1>
      <p>Administration et gestion du catalogue de formations</p>
    </div>
    
    <div class="content">
      <div class="stats-cards">
        <div class="stat-card">
          <div class="stat-number">8</div>
          <div class="stat-label">Cours actifs</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">6</div>
          <div class="stat-label">Enseignants</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">4</div>
          <div class="stat-label">Niveaux disponibles</div>
        </div>
        <div class="stat-card">
          <div class="stat-number">142</div>
          <div class="stat-label">Étudiants inscrits</div>
        </div>
      </div>

      <div class="section">
        <div class="section-header">
          <i class="fas fa-plus-circle"></i>
          <h2>Ajouter un Nouveau Cours</h2>
        </div>
        
        <form>
          <div class="form-grid">
            <div class="form-group">
              <label for="nomCours">Nom du cours</label>
              <div class="input-with-icon">
                <i class="fas fa-book"></i>
                <input type="text" id="nomCours" placeholder="Ex: Anglais" required>
              </div>
            </div>

            <div class="form-group">
              <label for="enseignant">Enseignant</label>
              <div class="input-with-icon">
                <i class="fas fa-chalkboard-teacher"></i>
                <input type="text" id="enseignant" placeholder="Ex: M.KOKODOKO" required>
              </div>
            </div>

            <div class="form-group">
              <label for="niveau">Niveau</label>
              <div class="input-with-icon">
                <i class="fas fa-chart-line"></i>
                <select id="niveau" required>
                  <option value="">-- Sélectionnez --</option>
                  <option value="A1">Niveau A1</option>
                  <option value="A2">Niveau A2</option>
                  <option value="B1">Niveau B1</option>
                  <option value="B2">Niveau B2</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="duree">Durée (heures)</label>
              <div class="input-with-icon">
                <i class="fas fa-clock"></i>
                <input type="number" id="duree" placeholder="Ex: 4h" required>
              </div>
            </div>
          </div>
          
          <button type="submit" class="submit-btn">
            <i class="fas fa-plus"></i>
            Ajouter le cours
          </button>
        </form>
      </div>

      <div class="section">
        <div class="section-header">
          <i class="fas fa-list"></i>
          <h2>Liste des Cours</h2>
        </div>
        
        <table>
          <thead>
            <tr>
              <th>Cours</th>
              <th>Enseignant</th>
              <th>Niveau</th>
              <th>Durée</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div style="display: flex; align-items: center; gap: 10px;">
                  <div class="course-icon">
                    <i class="fas fa-language"></i>
                  </div>
                  <div>
                    <div style="font-weight: 600;">Espagnol</div>
                    <div style="font-size: 12px; color: #666;">Cours de langue</div>
                  </div>
                </div>
              </td>
              <td>M. Klanlenou</td>
              <td><span class="level-badge level-a1">A1</span></td>
              <td>60h</td>
              <td class="actions">
                <button class="btn btn-edit">
                  <i class="fas fa-edit"></i>
                  Modifier
                </button>
                <button class="btn btn-delete">
                  <i class="fas fa-trash"></i>
                  Supprimer
                </button>
              </td>
            </tr>

            <tr>
              <td>
                <div style="display: flex; align-items: center; gap: 10px;">
                  <div class="course-icon">
                    <i class="fas fa-globe"></i>
                  </div>
                  <div>
                    <div style="font-weight: 600;">Anglais</div>
                    <div style="font-size: 12px; color: #666;">Cours de langue</div>
                  </div>
                </div>
              </td>
              <td>M. Tossou</td>
              <td><span class="level-badge level-a2">A2</span></td>
              <td>80h</td>
              <td class="actions">
                <button class="btn btn-edit">
                  <i class="fas fa-edit"></i>
                  Modifier
                </button>
                <button class="btn btn-delete">
                  <i class="fas fa-trash"></i>
                  Supprimer
                </button>
              </td>
            </tr>

            <tr>
              <td>
                <div style="display: flex; align-items: center; gap: 10px;">
                  <div class="course-icon">
                    <i class="fas fa-landmark"></i>
                  </div>
                  <div>
                    <div style="font-weight: 600;">Allemand</div>
                    <div style="font-size: 12px; color: #666;">Cours de langue</div>
                  </div>
                </div>
              </td>
              <td>M. Lawson</td>
              <td><span class="level-badge level-b1">B1</span></td>
              <td>100h</td>
              <td class="actions">
                <button class="btn btn-edit">
                  <i class="fas fa-edit"></i>
                  Modifier
                </button>
                <button class="btn btn-delete">
                  <i class="fas fa-trash"></i>
                  Supprimer
                </button>
              </td>
            </tr>

            <tr>
              <td>
                <div style="display: flex; align-items: center; gap: 10px;">
                  <div class="course-icon">
                    <i class="fas fa-font"></i>
                  </div>
                  <div>
                    <div style="font-weight: 600;">Français</div>
                    <div style="font-size: 12px; color: #666;">Cours de langue</div>
                  </div>
                </div>
              </td>
              <td>Mme Bossro</td>
              <td><span class="level-badge level-b2">B2</span></td>
              <td>120h</td>
              <td class="actions">
                <button class="btn btn-edit">
                  <i class="fas fa-edit"></i>
                  Modifier
                </button>
                <button class="btn btn-delete">
                  <i class="fas fa-trash"></i>
                  Supprimer
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    
    <div class="footer">
      &copy; 2023 GESCADMAC - Tous droits réservés
    </div>
  </div>

  <script>
    // Animation au chargement
    document.addEventListener('DOMContentLoaded', function() {
      const tableRows = document.querySelectorAll('tbody tr');
      tableRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
          row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
          row.style.opacity = '1';
          row.style.transform = 'translateX(0)';
        }, index * 100);
      });
    });

    // Gestion des boutons de suppression
    document.querySelectorAll('.btn-delete').forEach(button => {
      button.addEventListener('click', function() {
        const courseName = this.closest('tr').querySelector('td:first-child div div:first-child').textContent;
        if (confirm(`Êtes-vous sûr de vouloir supprimer le cours "${courseName}" ?`)) {
          this.closest('tr').style.opacity = '0';
          setTimeout(() => {
            this.closest('tr').remove();
          }, 300);
        }
      });
    });
  </script>
</body>
</html>
