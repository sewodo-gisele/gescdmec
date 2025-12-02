<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Administratif - GESCADMAC</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    :root {
      --primary: #4361ee;
      --secondary: #3f37c9;
      --success: #4cc9f0;
      --warning: #f72585;
      --info: #4895ef;
      --dark: #2b2d42;
      --light: #f8f9fa;
      --sidebar: #1e2a47;
      --card-hover: #4a5fc9;
    }

    body {
      margin: 0;
      display: flex;
      background: #f4f6f9;
      color: #333;
      min-height: 100vh;
    }

    /* Barre latérale */
    .sidebar {
      width: 260px;
      background: var(--sidebar);
      color: white;
      height: 100vh;
      padding: 25px 0;
      position: fixed;
      box-shadow: 3px 0 10px rgba(0,0,0,0.1);
      z-index: 100;
    }

    .logo {
      display: flex;
      align-items: center;
      padding: 0 25px 30px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      margin-bottom: 20px;
    }

    .logo i {
      font-size: 28px;
      margin-right: 12px;
      color: var(--success);
    }

    .logo h2 {
      font-size: 22px;
      font-weight: 600;
    }

    .sidebar-menu {
      padding: 0 15px;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      margin-bottom: 12px;
      padding: 14px 20px;
      border-radius: 8px;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .sidebar a i {
      margin-right: 12px;
      font-size: 18px;
      width: 24px;
      text-align: center;
    }

    .sidebar a:hover, .sidebar a.active {
      background: var(--primary);
      color: white;
      transform: translateX(5px);
    }

    /* Contenu principal */
    .main {
      flex: 1;
      padding: 30px;
      margin-left: 260px;
      width: calc(100% - 260px);
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .header h1 {
      color: var(--dark);
      font-weight: 600;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 18px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 20px rgba(0,0,0,0.15);
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: var(--primary);
    }

    .card:nth-child(2)::before {
      background: var(--success);
    }

    .card:nth-child(3)::before {
      background: var(--warning);
    }

    .card-icon {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: rgba(67, 97, 238, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      color: var(--primary);
      font-size: 28px;
    }

    .card:nth-child(2) .card-icon {
      background: rgba(76, 201, 240, 0.1);
      color: var(--success);
    }

    .card:nth-child(3) .card-icon {
      background: rgba(247, 37, 133, 0.1);
      color: var(--warning);
    }

    .card h3 {
      margin-bottom: 12px;
      color: var(--dark);
      font-weight: 600;
      font-size: 18px;
    }

    .card p {
      font-size: 32px;
      font-weight: 700;
      color: var(--dark);
    }

    .card .trend {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 10px;
      font-size: 14px;
      color: #28a745;
    }

    .card .trend.down {
      color: #dc3545;
    }

    /* Agenda */
    .agenda {
      background: white;
      border-radius: 16px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    .agenda-header {
      background: var(--primary);
      color: white;
      padding: 20px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .agenda-header h2 {
      font-weight: 600;
      font-size: 22px;
    }

    .agenda-actions {
      display: flex;
      gap: 10px;
    }

    .agenda-actions button {
      background: rgba(255,255,255,0.2);
      border: none;
      color: white;
      padding: 8px 15px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
      font-weight: 500;
    }

    .agenda-actions button:hover {
      background: rgba(255,255,255,0.3);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 18px 20px;
      text-align: left;
      border-bottom: 1px solid #eaeaea;
    }

    th {
      background-color: #f8fafc;
      font-weight: 600;
      color: var(--dark);
    }

    tr:hover {
      background-color: #f8fafc;
    }

    .statut {
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 20px;
      font-size: 14px;
      text-align: center;
      display: inline-block;
    }

    .statut.a-venir {
      background: rgba(255, 193, 7, 0.2);
      color: #e6a700;
    }

    .statut.termine {
      background: rgba(40, 167, 69, 0.2);
      color: #28a745;
    }

    .statut.annule {
      background: rgba(220, 53, 69, 0.2);
      color: #dc3545;
    }

    .teacher {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .teacher-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: var(--info);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 14px;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .sidebar {
        width: 80px;
        padding: 20px 0;
      }
      
      .logo h2, .sidebar a span {
        display: none;
      }
      
      .logo {
        justify-content: center;
        padding: 0 10px 30px;
      }
      
      .logo i {
        margin-right: 0;
      }
      
      .sidebar a {
        justify-content: center;
        padding: 15px;
      }
      
      .sidebar a i {
        margin-right: 0;
        font-size: 20px;
      }
      
      .main {
        margin-left: 80px;
        width: calc(100% - 80px);
      }
    }

    @media (max-width: 768px) {
      .cards {
        grid-template-columns: 1fr;
      }
      
      .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      
      table {
        display: block;
        overflow-x: auto;
      }
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div class="logo">
      <i class="fas fa-graduation-cap"></i>
      <h2>GESCADMAC</h2>
    </div>
    
    <div class="sidebar-menu">
      <a href="" class="active">
        <i class="fas fa-tachometer-alt"></i>
        <span>Dashboard</span>

        <a href="{{ route('etudiant.index') }}">
        <i class="fas fa-user-plus"></i>
        <span>etudiant</span>
      </a>
      
     
      <a href="{{ route('components.inscription') }}">
        <i class="fas fa-user-plus"></i>
        <span>Inscription</span>
      </a>

      <a href="{{ route('components.cours') }}">
        <i class="fas fa-book-open"></i>
        <span>Cours</span>
      </a>
      <a href="{{ route('components.paiement') }}">
        <i class="fas fa-credit-card"></i>
        <span>Paiements</span>
      </a>
      <!-- <a href="">
        <i class="fas fa-receipt"></i>
        <span>Reçus</span>
      </a> -->
      <a href="{{ route('components.besions') }}">
        <i class="fas fa-question-circle"></i>
        <span>Besion</span>
      </a>
    </div>
  </div>

  <div class="main">
    <div class="header">
      <h1>Tableau de Bord Administratif</h1>
      <div class="user-info">
        <div class="user-avatar">AD</div>
        <div>
          <div style="font-weight: 600;">Admin User</div>
          <div style="font-size: 14px; color: #6c757d;">Administrateur</div>
        </div>
      </div>
    </div>

    <div class="cards">
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-users"></i>
        </div>
        <h3>Étudiants inscrits</h3>
        <p>142</p>
        <div class="trend">
          <i class="fas fa-arrow-up"></i> 12% ce mois
        </div>
      </div>
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-receipt"></i>
        </div>
        <h3>Reçus enregistrés</h3>
        <p>67</p>
        <div class="trend">
          <i class="fas fa-arrow-up"></i> 8% ce mois
        </div>
      </div>
      <div class="card">
        <div class="card-icon">
          <i class="fas fa-hands-helping"></i>
        </div>
        <h3>Besoins exprimés</h3>
        <p>23</p>
        <div class="trend down">
          <i class="fas fa-arrow-down"></i> 5% ce mois
        </div>
      </div>
    </div>

    <div class="agenda">
      <div class="agenda-header">
        <h2><i class="far fa-calendar-alt"></i> Agenda de la semaine</h2>
        <div class="agenda-actions">
          <button><i class="fas fa-print"></i> Imprimer</button>
          <button><i class="fas fa-download"></i> Exporter</button>
        </div>
      </div>
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Activité</th>
            <th>Responsable</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Lundi </td>
            <td>09:00 - 11:00</td>
            <td>Allemand - Niveau débutant</td>
            <td class="teacher">
              <div class="teacher-avatar">MK</div>
              <span>M. KOKODOKO</span>
            </td>
            <td><span class="statut a-venir">À venir</span></td>
          </tr>
          <tr>
            <td>Mardi </td>
            <td>14:00 - 16:00</td>
            <td>Français - Grammaire avancée</td>
            <td class="teacher">
              <div class="teacher-avatar">MM</div>
              <span>Mme Martin</span>
            </td>
            <td><span class="statut a-venir">À venir</span></td>
          </tr>
          <tr>
            <td>Mercredi </td>
            <td>16:00 - 18:00</td>
            <td>Espagnol - Session intensive</td>
            <td class="teacher">
              <div class="teacher-avatar">DI</div>
              <span>Direction</span>
            </td>
            <td><span class="statut a-venir">À venir</span></td>
          </tr>
          <tr>
            <td>Jeudi </td>
            <td>15:00 - 17:00</td>
            <td>Russe - Conversation</td>
            <td class="teacher">
              <div class="teacher-avatar">MD</div>
              <span>M. Diallo</span>
            </td>
            <td><span class="statut a-venir">À venir</span></td>
          </tr>
          <tr>
            <td>Vendredi</td>
            <td>12:00 - 14:00</td>
            <td>Portugais - Culture et langue</td>
            <td class="teacher">
              <div class="teacher-avatar">MM</div>
              <span>Mme Martin</span>
            </td>
            <td><span class="statut a-venir">À venir</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>