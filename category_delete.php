<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('categories.php');
}

$id = (int) filter_input(INPUT_POST, 'id');

if ($id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
    }
}

redirectTo('categories.php');
