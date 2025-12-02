<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des Étudiants - ACADEMY</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      min-height: 100vh;
      padding: 40px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    h1 {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 25px;
      color: #1e3c72;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .btn-primary {
      background: #1e3c72;
      color: white;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-primary:hover {
      background: #16315d;
    }

    .table-container {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 20px;
      border-left: 4px solid #1e3c72;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    table th {
      background: #1e3c72;
      color: white;
      padding: 12px;
      text-align: left;
      font-size: 14px;
    }

    table td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      font-size: 14px;
      color: #333;
    }

    .actions button, .actions a {
      padding: 6px 12px;
      font-size: 12px;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-weight: 600;
    }

    .btn-view { background: #17a2b8; color: white; }
    .btn-edit { background: #007bff; color: white; }
    .btn-del { background: #dc3545; color: white; }

    .btn-view:hover { background: #117a8b; }
    .btn-edit:hover { background: #0056b3; }
    .btn-del:hover { background: #b02a37; }

    @media(max-width: 768px) {
      table td, table th {
        font-size: 13px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Étudiants <a href="#" class="btn-primary"><i class="fas fa-plus"></i> Nouvel Étudiant</a></h1>

    <div class="table-container">
      <h3 style="color:#1e3c72; margin-bottom:15px;">Liste des Étudiants</h3>

      <table>
        <thead>
          <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Date de Naissance</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td>Sewodo Akoua Gisele</td>
            <td>sewodogisele77@gmail.com</td>
            <td>96685724</td>
            <td>07/05/2000</td>
            <td class="actions">
              <a href="etudiant.show" class="btn-view"><i class="fas fa-eye"></i> Voir</a>
              <a href="" class="btn-edit"><i class="fas fa-edit"></i> Modifier</a>
              <button class="btn-del"><i class="fas fa-trash"></i> Supprimer</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</body>

       <script>
  // BOUTON SUPPRIMER
  document.querySelectorAll(".btn-del").forEach(btn => {
      btn.addEventListener("click", function () {
          if (confirm("Voulez-vous vraiment supprimer cet étudiant ?")) {
              this.closest("tr").remove();
              alert("Étudiant supprimé !");
          }
      });
  });

  // BOUTON VOIR
  document.querySelectorAll(".btn-view").forEach(btn => {
      btn.addEventListener("click", function () {
          window.location.href = "voir_etudiant.blade.php"; 
      });
  });

  // BOUTON MODIFIER
  document.querySelectorAll(".btn-edit").forEach(btn => {
      btn.addEventListener("click", function () {
          window.location.href = "modifier_etudiant.blade.php"; 
      });
  });
</script>

</html>
