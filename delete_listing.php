<?php
require_once __DIR__ . '/data_provider.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id > 0) {
    try {
        $pdo = getPdo();
        $stmt = $pdo->prepare('DELETE FROM listings WHERE id = :id');
        $stmt->execute([':id' => $id]);
    } catch (Throwable $e) {
        // error_log($e->getMessage());
    }
}

header('Location: admin.php');
exit;
