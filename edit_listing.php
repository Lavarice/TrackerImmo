
<?php
require_once __DIR__ . '/data_provider.php';

$pdo = getPdo();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];
$title = '';
$type = 'maison';
$price = '';
$location = '';
$url = '';
$imageUrl = '';
$isFavorite = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? 'maison';
    $price = trim($_POST['price'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');
    $isFavorite = isset($_POST['is_favorite']) ? 1 : 0;

    if ($title === '') {
        $errors[] = 'Le titre est obligatoire.';
    }
    if ($type !== 'maison' && $type !== 'terrain') {
        $errors[] = 'Le type doit être "maison" ou "terrain".';
    }
    if ($price === '' || !ctype_digit($price)) {
        $errors[] = 'Le prix doit être un entier positif.';
    }
    if ($location === '') {
        $errors[] = 'La ville est obligatoire.';
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE listings SET title = :title, type = :type, price = :price, location = :location, url = :url, image_url = :image_url, is_favorite = :fav WHERE id = :id');
            $stmt->execute([
                ':title' => $title,
                ':type' => $type,
                ':price' => (int)$price,
                ':location' => $location,
                ':url' => $url,
                ':image_url' => $imageUrl,
                ':fav' => $isFavorite,
                ':id' => $id,
            ]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO listings (title, type, price, location, url, image_url, is_favorite) VALUES (:title, :type, :price, :location, :url, :image_url, :fav)');
            $stmt->execute([
                ':title' => $title,
                ':type' => $type,
                ':price' => (int)$price,
                ':location' => $location,
                ':url' => $url,
                ':image_url' => $imageUrl,
                ':fav' => $isFavorite,
            ]);
        }

        header('Location: admin.php');
        exit;
    }
} elseif ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM listings WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    if ($row) {
        $title = $row['title'];
        $type = $row['type'];
        $price = (string)$row['price'];
        $location = $row['location'];
        $url = $row['url'];
        $imageUrl = $row['image_url'];
        $isFavorite = (int)$row['is_favorite'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $id > 0 ? 'Modifier une annonce' : 'Créer une annonce' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header">
    <h1><?= $id > 0 ? 'Modifier une annonce' : 'Créer une annonce' ?></h1>
    <p>Formulaire pour ajouter/éditer une annonce que vous voulez suivre.</p>
</header>

<main class="container">
    <section class="card">
        <p style="margin-bottom:1rem;"><a href="admin.php">⬅ Retour à la liste des annonces</a></p>

        <?php if (!empty($errors)): ?>
            <div class="empty-state" style="background:#fee2e2;border-color:#fecaca;color:#b91c1c;">
                <?php foreach ($errors as $e): ?>
                    <div><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="search-form">
            <input type="hidden" name="id" value="<?= (int)$id ?>">

            <div class="form-group">
                <label for="title">Titre</label>
                <input type="text" name="title" id="title" required value="<?= htmlspecialchars($title) ?>">
            </div>

            <div class="form-group">
                <label for="type">Type de bien</label>
                <select name="type" id="type" required>
                    <option value="maison" <?= $type === 'maison' ? 'selected' : '' ?>>Maison</option>
                    <option value="terrain" <?= $type === 'terrain' ? 'selected' : '' ?>>Terrain</option>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Prix (€)</label>
                <input type="number" name="price" id="price" min="0" step="1000" required value="<?= htmlspecialchars($price) ?>">
            </div>

            <div class="form-group">
                <label for="location">Ville</label>
                <input type="text" name="location" id="location" required value="<?= htmlspecialchars($location) ?>">
            </div>

            <div class="form-group">
                <label for="url">URL de l'annonce (ex: Leboncoin)</label>
                <input type="url" name="url" id="url" value="<?= htmlspecialchars($url) ?>" placeholder="https://...">
            </div>

            <div class="form-group">
                <label for="image_url">URL de la photo</label>
                <input type="url" name="image_url" id="image_url" value="<?= htmlspecialchars($imageUrl) ?>" placeholder="https://...">
            </div>

            <div class="form-group" style="flex-direction:row;align-items:center;gap:0.5rem;margin-top:0.5rem;">
                <input type="checkbox" name="is_favorite" id="is_favorite" <?= $isFavorite ? 'checked' : '' ?>>
                <label for="is_favorite">Marquer comme sauvegardée</label>
            </div>

            <button type="submit" class="btn-primary" style="margin-top:0.5rem;">Enregistrer</button>
        </form>
    </section>
</main>

<footer class="footer">
    <small>Renseignez ici les annonces que vous récupérez manuellement (titre, prix, URL, photo, etc.).</small>
</footer>
</body>
</html>
