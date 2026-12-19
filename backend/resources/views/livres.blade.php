<!DOCTYPE html>
<html>
<head>
    <title>Mes Livres</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #333; color: white; }
        input { padding: 8px; margin: 5px; width: 150px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Mes Livres</h1>
    <h3>Ajouter un livre</h3>
    <input id="titre" placeholder="Titre">
    <input id="auteur" placeholder="Auteur">
    <input id="prix" type="number" placeholder="Prix">
    <input id="quantite" type="number" placeholder="Quantité">
    <button onclick="ajouter()">Ajouter</button>
    <table>
        <thead>
            <tr><th>Titre</th><th>Auteur</th><th>Prix</th><th>Quantité</th><th>Action</th></tr>
        </thead>
        <tbody id="liste"></tbody>
    </table>
<script>
async function charger() {
    let res = await fetch('/api/livres');
    let data = await res.json();
    let html = '';
    data.data.forEach(l => {
        html += `<tr><td>${l.titre}</td><td>${l.auteur}</td><td>${l.prix}</td><td>${l.quantite}</td><td><button onclick="supprimer(${l.id})" style="background:red">Supprimer</button></td></tr>`;
    });
    document.getElementById('liste').innerHTML = html;
}
async function ajouter() {
    await fetch('/api/livres', {
        method: 'POST',
        headers: {'Content-Type':'application/json','Accept':'application/json'},
        body: JSON.stringify({
            titre: document.getElementById('titre').value,
            auteur: document.getElementById('auteur').value,
            prix: document.getElementById('prix').value,
            quantite: document.getElementById('quantite').value
        })
    });
    charger();
}
async function supprimer(id) {
    await fetch('/api/livres/'+id, {method:'DELETE', headers:{'Accept':'application/json'}});
    charger();
}
charger();
</script>
</body>
</html>