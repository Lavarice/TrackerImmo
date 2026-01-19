<?php

/**
 * Connexion à la base MySQL (XAMPP).
 * Adapte les constantes ci-dessous selon ta config.
 */

const DB_HOST = '127.0.0.1';
const DB_NAME = 'tracker_immo';
const DB_USER = 'root';
const DB_PASS = '';

function getPdo(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    return $pdo;
}

/**
 * Récupère les annonces en base selon les critères (MySQL directement).
 */
function fetchListingsFromDb(array $criteria): array
{
    $type = $criteria['type'] ?? 'tous';
    $maxPrice = isset($criteria['max_price']) && $criteria['max_price'] !== ''
        ? (int) $criteria['max_price']
        : null;
    $minPrice = isset($criteria['min_price']) && $criteria['min_price'] !== ''
        ? (int) $criteria['min_price']
        : null;
    $location = isset($criteria['location']) ? trim($criteria['location']) : '';
    $keywords = isset($criteria['q']) ? trim($criteria['q']) : '';
    $favoritesOnly = !empty($criteria['favorites_only']);
    $sort = $criteria['sort'] ?? 'recent';

    try {
        $pdo = getPdo();

        $sql = 'SELECT id, title, type, price, location, url, image_url, is_favorite FROM listings WHERE 1=1';
        $params = [];

        if ($type !== 'tous') {
            $sql .= ' AND type = :type';
            $params[':type'] = $type;
        }

        if ($minPrice !== null) {
            $sql .= ' AND price >= :min_price';
            $params[':min_price'] = $minPrice;
        }

        if ($maxPrice !== null) {
            $sql .= ' AND price <= :max_price';
            $params[':max_price'] = $maxPrice;
        }

        if ($location !== '') {
            $sql .= ' AND location LIKE :location';
            $params[':location'] = '%' . $location . '%';
        }

        if ($favoritesOnly) {
            $sql .= ' AND is_favorite = 1';
        }

        if ($keywords !== '') {
            $sql .= ' AND title LIKE :keywords';
            $params[':keywords'] = '%' . $keywords . '%';
        }

        switch ($sort) {
            case 'price_asc':
                $sql .= ' ORDER BY price ASC, created_at DESC';
                break;
            case 'price_desc':
                $sql .= ' ORDER BY price DESC, created_at DESC';
                break;
            case 'recent':
            default:
                $sql .= ' ORDER BY created_at DESC, id DESC';
                break;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $rows = $stmt->fetchAll();

        return normalizeListings($rows);
    } catch (Throwable $e) {
        // En cas d'erreur de BDD, on renvoie un tableau vide.
        // Tu peux aussi faire error_log($e->getMessage()); pour déboguer.
        return [];
    }
}

/**
 * (Optionnel) Récupère les annonces via une API Python locale
 * exposant les mêmes critères sur http://127.0.0.1:5000/ads.
 * Retourne null si l'appel échoue pour pouvoir retomber sur la BDD.
 */
function fetchListingsFromApi(array $criteria): ?array
{
    $query = http_build_query([
        'type'           => $criteria['type'] ?? 'tous',
        'min_price'      => $criteria['min_price'] ?? '',
        'max_price'      => $criteria['max_price'] ?? '',
        'location'       => $criteria['location'] ?? '',
        'q'              => $criteria['q'] ?? '',
        'favorites_only' => !empty($criteria['favorites_only']) ? '1' : '0',
        'sort'           => $criteria['sort'] ?? 'recent',
    ]);

    $url = 'http://127.0.0.1:5000/ads?' . $query;

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 3,
        ],
    ]);

    $json = @file_get_contents($url, false, $context);
    if ($json === false) {
        return null;
    }

    $data = json_decode($json, true);
    if (!is_array($data)) {
        return null;
    }

    return $data;
}

/**
 * Harmonise le format des annonces (API ou BDD) pour le reste du site.
 */
function normalizeListings(array $rows): array
{
    $out = [];

    foreach ($rows as $row) {
        $out[] = [
            'id'          => isset($row['id']) ? (int) $row['id'] : 0,
            'title'       => isset($row['title']) ? (string) $row['title'] : '',
            'type'        => isset($row['type']) ? (string) $row['type'] : '',
            'price'       => isset($row['price']) ? (int) $row['price'] : 0,
            'location'    => isset($row['location']) ? (string) $row['location'] : '',
            'url'         => isset($row['url']) ? (string) $row['url'] : '',
            'image_url'   => isset($row['image_url']) ? (string) $row['image_url'] : '',
            'is_favorite' => !empty($row['is_favorite']) ? 1 : 0,
        ];
    }

    return $out;
}

/**
 * Point d'entrée utilisé par le site :
 * - tente d'abord l'API Python si elle est disponible,
 * - sinon retombe sur la BDD MySQL locale.
 */
function fetchListings(array $criteria): array
{
    $fromApi = fetchListingsFromApi($criteria);
    if (is_array($fromApi)) {
        return normalizeListings($fromApi);
    }

    return fetchListingsFromDb($criteria);
}

