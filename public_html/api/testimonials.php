<?php
/**
 * Public Read-Only Testimonials & Verified Ratings JSON Endpoint
 * Returns only verified and published client reviews from MySQL.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$pdo = getDbConnection();
if (!$pdo) {
    jsonResponse([
        'success' => true,
        'summary' => ['total_reviews' => 0, 'rated_reviews' => 0, 'average_rating' => null],
        'testimonials' => [],
    ]);
}

try {
    $stmt = $pdo->query('
        SELECT id, client_name, city, category, format_type, rating, avatar_url, quote_text, video_url, is_verified, created_at
        FROM testimonials
        WHERE is_published = 1 AND is_verified = 1
        ORDER BY sort_order ASC, id DESC
        LIMIT 24
    ');
    $rows = $stmt->fetchAll();

    $ratedSum = 0;
    $ratedCount = 0;
    $items = [];

    foreach ($rows as $row) {
        $rating = $row['rating'] !== null ? max(1, min(5, (int) $row['rating'])) : null;
        if ($rating !== null) {
            $ratedSum += $rating;
            $ratedCount++;
        }
        $items[] = [
            'id' => (int) $row['id'],
            'client_name' => $row['client_name'],
            'city' => $row['city'],
            'category' => $row['category'],
            'format_type' => $row['format_type'],
            'rating' => $rating,
            'avatar_url' => $row['avatar_url'],
            'quote_text' => $row['quote_text'],
            'video_url' => $row['video_url'],
            'is_verified' => (bool) $row['is_verified'],
        ];
    }

    jsonResponse([
        'success' => true,
        'summary' => [
            'total_reviews' => count($items),
            'rated_reviews' => $ratedCount,
            'average_rating' => $ratedCount > 0 ? round($ratedSum / $ratedCount, 1) : null,
        ],
        'testimonials' => $items,
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => true,
        'summary' => ['total_reviews' => 0, 'rated_reviews' => 0, 'average_rating' => null],
        'testimonials' => [],
    ]);
}
