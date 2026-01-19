<?php
require_once __DIR__ . '/data_provider.php';

$type = $_GET['type'] ?? 'tous';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$location = $_GET['location'] ?? '';
$keywords = $_GET['q'] ?? '';
$sort = $_GET['sort'] ?? 'recent';
$favoritesOnly = isset($_GET['favorites_only']) && $_GET['favorites_only'] === '1';

$criteria = [
    'type' => $type,
    'min_price' => $minPrice,
    'max_price' => $maxPrice,
    'location' => $location,
    'q' => $keywords,
    'sort' => $sort,
    'favorites_only' => $favoritesOnly,
];

$listings = fetchListings($criteria);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche - Tracker Immo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="header">
        <h1>Résultats de recherche</h1>
        <p>Annonces filtrées selon vos critères.</p>
    </header>

    <main class="container">
        <section class="card">
            <p>
                <strong>Type :</strong> <?= htmlspecialchars($type) ?> |
                <strong>Prix min :</strong> <?= $minPrice !== '' ? number_format((int)$minPrice, 0, ',', ' ') . ' €' : 'aucun' ?> |
                <strong>Prix max :</strong> <?= $maxPrice !== '' ? number_format((int)$maxPrice, 0, ',', ' ') . ' €' : 'aucun' ?> |
                <strong>Ville :</strong> <?= $location !== '' ? htmlspecialchars($location) : 'toutes' ?> |
                <strong>Mots-clés :</strong> <?= $keywords !== '' ? htmlspecialchars($keywords) : 'aucun' ?> |
                <strong>Favoris uniquement :</strong> <?= $favoritesOnly ? 'oui' : 'non' ?> |
                <strong>Tri :</strong>
                <?php
                    $sortLabel = 'Plus récentes';
                    if ($sort === 'price_asc') {
                        $sortLabel = 'Prix croissant';
                    } elseif ($sort === 'price_desc') {
                        $sortLabel = 'Prix décroissant';
                    }
                    echo htmlspecialchars($sortLabel);
                ?>
            </p>
            <p style="margin-top:0.5rem; font-size:0.9rem;">
                <a href="index.php">Modifier les critères</a>
            </p>

            <?php if (empty($listings)): ?>
                <div class="empty-state">
                    Aucune annonce fictive ne correspond à ces critères.<br>
                    Branchez votre propre source de données pour interroger un vrai site ou une API.
                </div>
            <?php else: ?>
                <div class="results-list">
                    <?php foreach ($listings as $ad): ?>
                        <article class="result-card">
                            <?php if (!empty($ad['image_url'])): ?>
                                <div class="result-media">
                                    <img src="<?= htmlspecialchars($ad['image_url']) ?>" alt="Photo de <?= htmlspecialchars($ad['title']) ?>">
                                </div>
                            <?php endif; ?>

                            <header class="result-header">
                                <h3 class="result-title"><?= htmlspecialchars($ad['title']) ?></h3>
                                <p class="result-price">
                                    <?= number_format((int)$ad['price'], 0, ',', ' ') ?> €
                                </p>
                            </header>

                            <p class="result-meta">
                                <span class="badge"><?= htmlspecialchars(ucfirst($ad['type'])) ?></span>
                                <span class="result-location"><?= htmlspecialchars($ad['location']) ?></span>
                            </p>
                            <footer class="result-footer">
                                <?php if (!empty($ad['url'])): ?>
                                    <a class="btn-link" href="<?= htmlspecialchars($ad['url']) ?>" target="_blank" rel="noopener noreferrer">Voir l'annonce</a>
                                <?php endif; ?>

                                <?php
                                    $returnUrl = htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8');
                                ?>
                                <form method="post" action="favorite.php" class="fav-form">
                                    <input type="hidden" name="id" value="<?= (int)$ad['id'] ?>">
                                    <input type="hidden" name="return_url" value="<?= $returnUrl ?>">
                                    <?php if (!empty($ad['is_favorite'])): ?>
                                        <input type="hidden" name="action" value="remove">
                                        <button type="submit" class="btn-fav btn-fav--active" title="Retirer des sauvegardées">★ Sauvegardée</button>
                                    <?php else: ?>
                                        <input type="hidden" name="action" value="add">
                                        <button type="submit" class="btn-fav" title="Sauvegarder cette annonce">☆ Sauvegarder</button>
                                    <?php endif; ?>
                                </form>
                            </footer>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="footer">
        <small>Les annonces affichées sont un exemple local. Remplacez data_provider.php par votre propre logique.</small>
    </footer>
</body>
</html>
