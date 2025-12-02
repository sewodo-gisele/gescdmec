<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Détails Étudiant</title>
  <style>
    body { font-family: 'Segoe UI'; background:#f4f6f9; padding:40px; }
    .card { max-width:500px; margin:auto; background:white; padding:20px; border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);}
    h2 { color:#1e3c72; margin-bottom:20px; }
    .info { margin-bottom:12px; font-size:16px; }
    .btn { padding:10px 15px; text-decoration:none; background:#1e3c72; color:white; border-radius:6px; }
  </style>
</head>

<body>

<div class="card">
    <h2>Détails de l'étudiant</h2>

    <div class="info"><strong>Nom :</strong> {{ $etudiant->nom }} {{ $etudiant->prenom }}</div>
    <div class="info"><strong>Email :</strong> {{ $etudiant->email }}</div>
    <div class="info"><strong>Téléphone :</strong> {{ $etudiant->phone }}</div>
    <div class="info"><strong>Date de naissance :</strong> {{ $etudiant->date_de_naissance }}</div>
    <div class="info"><strong>Adresse :</strong> {{ $etudiant->adresse }}</div>

    <a href="{{ route('etudiant.index') }}" class="btn">Retour</a>
</div>

</body>
</html>
