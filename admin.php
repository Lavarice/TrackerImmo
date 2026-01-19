<?php
require_once __DIR__ . '/data_provider.php';

try {
    $pdo = getPdo();
    $stmt = $pdo->query('SELECT id, title, type, price, location, url, is_favorite, created_at FROM listings ORDER BY created_at DESC, id DESC');
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
    $rows = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration des annonces</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
    <h1>Administration des annonces</h1>
    <p>Ajoutez, modifiez ou supprimez vos annonces (ex : issues de Leboncoin).</p>
</header>

<main class="container">
    <section class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; gap:1rem; flex-wrap:wrap;">
            <div>
                <a href="index.php">⬅ Retour à la recherche</a>
            </div>
            <div>
                <a href="edit_listing.php" class="btn-primary">+ Nouvelle annonce</a>
            </div>
        </div>

        <?php if (empty($rows)): ?>
            <div class="empty-state">
                Aucune annonce en base pour le moment.<br>
                Commencez par en créer une en cliquant sur « Nouvelle annonce ».
            </div>
        <?php else: ?>
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Type</th>
                        <th>Prix</th>
                        <th>Ville</th>
                        <th>Favori</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td><?= (int)$row['id'] ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['type']) ?></td>
                            <td><?= number_format((int)$row['price'], 0, ',', ' ') ?> €</td>
                            <td><?= htmlspecialchars($row['location']) ?></td>
                            <td><?= !empty($row['is_favorite']) ? '★' : '☆' ?></td>
                            <td class="admin-actions">
                                <a href="edit_listing.php?id=<?= (int)$row['id'] ?>">Éditer</a>
                                <form action="delete_listing.php" method="post" onsubmit="return confirm('Supprimer cette annonce ?');">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <button type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <small>Interface d'administration locale. Ajoutez ici les annonces que vous voulez suivre.</small>
</footer>
</body>
</html>
