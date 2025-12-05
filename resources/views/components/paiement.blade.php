<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Paiement - GESCADMAC</title>
  <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI'; background: #f4f6f9; padding: 20px; }
    .container { width: 90%; max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
    h2 { color: #1e3c72; margin-bottom: 15px; }
    label { font-weight: 600; margin-top: 10px; display: block; }
    input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; }
    button { margin-top: 15px; padding: 12px; width: 100%; border: none; background: #1e3c72; color: white; font-size: 16px; border-radius: 6px; cursor: pointer; }
    button:hover { background: #2a5298; }
    table { width: 100%; border-collapse: collapse; margin-top: 25px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #1e3c72; color: white; }
    .actions button { padding: 7px 12px; margin-right: 5px; border: none; border-radius: 5px; }
    .edit { background: orange; color: white; }
    .delete { background: red; color: white; }
    .print-btn { background: green; color: white; }
    #recu-section { display: none; background: #fff; padding: 20px; border: 2px solid #1e3c72; border-radius: 8px; margin-top: 20px; }
  </style>
</head>

<body>
<div class="container">

    <h2>Ajouter un paiement</h2>

    {{-- FORMULAIRE D'AJOUT --}}
    <form action="{{ route('paiement.store') }}" method="POST">
        @csrf

        <label>Étudiant</label>
        <select name="etudiant_id" required>
            <option value="">-- Sélectionner un étudiant --</option>
            @foreach($etudiants as $etudiant)
                <option value="{{ $etudiant->id }}">{{ $etudiant->nom }} {{ $etudiant->prenom }}</option>
            @endforeach
        </select>

        <label>Méthode de paiement</label>
        <select name="methode" required>
            <option value="Mobile Money">Mobile Money</option>
            <option value="Carte Bancaire">Carte Bancaire</option>
            <option value="Espèces">Espèces</option>
        </select>

        <label>Montant (FCFA)</label>
        <input type="number" name="montant" required>

        <button type="submit">Payer maintenant</button>
    </form>


    {{-- LISTE DES PAIEMENTS --}}
    <h2 style="margin-top:30px;">Liste des paiements</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Nom & Prénom</th>
            <th>Méthode</th>
            <th>Montant</th>
            <th>Référence</th>
            <th>Actions</th>
        </tr>

        @foreach($paiements as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->etudiant->nom }} {{ $p->etudiant->prenom }}</td>
            <td>{{ $p->methode }}</td>
            <td>{{ number_format($p->montant, 0, ',', ' ') }} FCFA</td>
            <td>{{ $p->reference }}</td>
            <td class="actions">
                <form action="{{ route('paiement.delete', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="delete">Supprimer</button>
                </form>

                <button onclick="afficherRecu({{ json_encode($p) }})" class="print-btn">
                    Voir reçu
                </button>
            </td>
        </tr>
        @endforeach
    </table>


    {{-- REÇU --}}

    <div id="recu-section">
        <h2>REÇU DE PAIEMENT</h2>
        <p><strong>Nom :</strong> <span id="r_nom"></span></p>
        <p><strong>Prénom :</strong> <span id="r_prenom"></span></p>
        <p><strong>Méthode :</strong> <span id="r_methode"></span></p>
        <p><strong>Montant :</strong> <span id="r_montant"></span> FCFA</p>
        <p><strong>Référence :</strong> <span id="r_reference"></span></p>
        <p><strong>Date :</strong> <span id="r_date"></span></p>

        <button onclick="window.print()">Imprimer le reçu</button>
    </div>

</div>

<script>
function afficherRecu(p) {
    document.getElementById("recu-section").style.display = "block";

    document.getElementById("r_nom").textContent = p.etudiant.nom;
    document.getElementById("r_prenom").textContent = p.etudiant.prenom;
    document.getElementById("r_methode").textContent = p.methode;
    document.getElementById("r_montant").textContent = p.montant;
    document.getElementById("r_reference").textContent = p.reference;
    document.getElementById("r_date").textContent = new Date(p.created_at).toLocaleDateString('fr-FR');
}
</script>

</body>
</html>
