<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des étudiants</title>
  <style>
    body { font-family: 'Segoe UI'; background:#f6f8fb; padding:30px; }
    .container { max-width:1100px; margin:auto; }
    table { width:100%; border-collapse:collapse; background:white; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
    th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #eee; }
    th { background:#1e3c72; color:white; }
    .btn { padding:8px 12px; border-radius:6px; text-decoration:none; color:white; }
    .btn-primary { background:#1e3c72; }
    .btn-success { background:#198754; }
    .btn-danger { background:#dc3545; }
    .toolbar { margin-bottom:15px; display:flex; justify-content:space-between; align-items:center; }
  </style>
</head>
<body>
  <div class="container">
    <div class="toolbar">
      <h1>Étudiants</h1>
      <a href="{{ route('etudiant.ajouter_un_etudiant') }}" class="btn btn-success">Ajouter un étudiant</a>
    </div>

    @if(session('success'))
      <div style="background:#d1e7dd; color:#0f5132; padding:10px 15px; border-radius:6px; margin-bottom:12px;">{{ session('success') }}</div>
    @endif

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Date de naissance</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @forelse($etudiants as $etudiant)
        <tr>
          <td>{{ $etudiant->id }}</td>
          <td>{{ $etudiant->nom }} {{ $etudiant->prenom }}</td>
          <td>{{ $etudiant->email }}</td>
          <td>{{ $etudiant->phone }}</td>
          <td>{{ $etudiant->date_de_naissance }}</td>
          <td>
            <a href="{{ route('etudiant.show', $etudiant->id) }}" class="btn btn-primary">Voir</a>
            <a href="{{ route('etudiant.edit', $etudiant->id) }}" class="btn btn-success">Modifier</a>
            <form action="{{ route('etudiant.destroy', $etudiant->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Supprimer cet étudiant ?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Supprimer</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6">Aucun étudiant trouvé.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  </body>
</html>
