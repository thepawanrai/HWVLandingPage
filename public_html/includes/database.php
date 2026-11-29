<?php
/**
 * Database Connection Helper (PDO MySQL with Prepared Statements)
 */

if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Direct access forbidden.');
}

function isDatabaseConfigured(): bool
{
    return DB_NAME !== '' && DB_NAME !== 'REPLACE_WITH_MYSQL_DB_NAME'
        && DB_USER !== '' && DB_USER !== 'REPLACE_WITH_MYSQL_USER';
}

function getDbConnection(): ?PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!isDatabaseConfigured()) {
        return null;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        error_log('Health Wealth Vaastu DB Error: ' . $e->getMessage());
        return null;
    }
}
