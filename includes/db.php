<?php

$host = 'sql313.infinityfree.com';
$name = 'if0_41469155_primecart';
$user = 'if0_41469155';
$pass = 'yR1btAkSUOUM';
$port = '3306';


function db(): PDO {
    global $host, $name, $user, $pass, $port;
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die(
                'Database connection failed. Please check includes/db.php settings.<br>'
                . '<small>' . htmlspecialchars($e->getMessage()) . '</small>'
            );
        }
    }

    return $pdo;
}
