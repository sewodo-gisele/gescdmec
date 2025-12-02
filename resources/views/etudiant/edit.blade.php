<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Étudiant</title>
  <style>
    body { font-family: 'Segoe UI'; background:#e9ecef; padding:40px; }
    .card { max-width:600px; margin:auto; background:white; padding:25px; border-radius:10px; box-shadow:0 5px 20px rgba(0,0,0,0.1);} 
    label { font-weight:bold; }
    input, textarea { width:100%; padding:10px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc; }
    .btn-save { background:#1e3c72; color:white; padding:10px 20px; border-radius:6px; border:none; cursor:pointer; }
    .btn-back { background:#6c757d; color:white; padding:10px 20px; border-radius:6px; text-decoration:none; }
  </style>
</head>

<body>

<div class="card">
    <h2 style="color:#1e3c72; margin-bottom:20px;">Modifier l'étudiant</h2>

    <form action="{{ route('etudiant.update', $etudiant->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nom</label>
        <input type="text" name="nom" value="{{ old('nom', $etudiant->nom) }}">

        <label>Prénom</label>
        <input type="text" name="prenom" value="{{ old('prenom', $etudiant->prenom) }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $etudiant->email) }}">

        <label>Téléphone</label>
        <input type="text" name="phone" value="{{ old('phone', $etudiant->phone) }}">

        <label>Date de naissance</label>
        <input type="date" name="date_de_naissance" value="{{ old('date_de_naissance', $etudiant->date_de_naissance) }}">

        <label>Adresse</label>
        <textarea name="adresse">{{ old('adresse', $etudiant->adresse) }}</textarea>

        <button class="btn-save">Mettre à jour</button>
        <a href="{{ route('etudiant.index') }}" class="btn-back">Annuler</a>
    </form>

</div>

</body>
</html>

