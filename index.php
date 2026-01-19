<?php
// Page d'accueil : formulaire de recherche
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tracker Annonces Immo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="header">
        <h1>Tracker d'annonces immobilières</h1>
        <p>Recherchez des maisons ou terrains à vendre selon votre budget.</p>
        <p style="margin-top:0.5rem;font-size:0.9rem;"><a href="admin.php" style="color:#bfdbfe;">Accéder à l'administration des annonces</a></p>
    </header>

    <main class="container">
        <section class="card">
            <h2>Filtrer les annonces</h2>
            <form action="search.php" method="get" class="search-form">
                <div class="form-group">
                    <label for="type">Type de bien</label>
                    <select name="type" id="type" required>
                        <option value="">-- Choisir --</option>
                        <option value="maison">Maison</option>
                        <option value="terrain">Terrain</option>
                        <option value="tous">Tous</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="min_price">Prix minimum (€)</label>
                    <input type="number" name="min_price" id="min_price" min="0" step="1000" placeholder="Ex: 50000">
                </div>

                <div class="form-group">
                    <label for="max_price">Prix maximum (€)</label>
                    <input type="number" name="max_price" id="max_price" min="0" step="1000" placeholder="Ex: 250000">
                </div>

                <div class="form-group">
                    <label for="location">Ville (optionnel)</label>
                    <input type="text" name="location" id="location" placeholder="Ex: Paris, Lyon...">
                </div>

                <div class="form-group">
                    <label for="q">Mots-clés (titre)</label>
                    <input type="text" name="q" id="q" placeholder="Ex: jardin, rénové, piscine...">
                </div>

                <div class="form-group">
                    <label for="sort">Trier par</label>
                    <select name="sort" id="sort">
                        <option value="recent">Plus récentes</option>
                        <option value="price_asc">Prix croissant</option>
                        <option value="price_desc">Prix décroissant</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="favorites_only">Sauvegardées uniquement</label>
                    <select name="favorites_only" id="favorites_only">
                        <option value="0">Non</option>
                        <option value="1">Oui</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary">Rechercher</button>
            </form>
        </section>
    </main>

    <footer class="footer">
        <small>Prototype local de suivi d'annonces. Branchez votre propre source de données.</small>
    </footer>
</body>
</html>
