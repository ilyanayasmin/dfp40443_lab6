<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Padam melalui POST sahaja, bukan pautan
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('index.php');
}

try {
    $query = $pdo->prepare('DELETE FROM equipment WHERE id = ?');
    $query->execute([(int) filter_input(INPUT_POST, 'id')]);
    redirectTo('index.php?status=deleted');

} catch (PDOException $error) {
    error_log($error->getMessage());
    redirectTo('index.php?status=in_use');
}
