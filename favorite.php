<?php
require_once __DIR__ . '/data_provider.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$action = $_POST['action'] ?? 'add';
$returnUrl = $_POST['return_url'] ?? 'index.php';

// Sécurité simple : on n'autorise que des redirections internes basiques
if (strpos($returnUrl, 'http://') === 0 || strpos($returnUrl, 'https://') === 0) {
    $returnUrl = 'index.php';
}

if ($id > 0) {
    try {
        $pdo = getPdo();
        $isFavorite = $action === 'remove' ? 0 : 1;

        $stmt = $pdo->prepare('UPDATE listings SET is_favorite = :fav WHERE id = :id');
        $stmt->execute([
            ':fav' => $isFavorite,
            ':id' => $id,
        ]);
    } catch (Throwable $e) {
        // En cas d'erreur on peut logguer si besoin
        // error_log($e->getMessage());
    }
}

header('Location: ' . $returnUrl);
exit;
