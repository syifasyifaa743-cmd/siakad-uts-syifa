<?php

require_once '../src/Auth.php';
require_once '../config/database.php';

Auth::check();

$id = $_GET['id'];

$pdo = Database::connect();

$stmt = $pdo->prepare(
    "UPDATE dosen
     SET deleted_at = NULL
     WHERE id = :id"
);

$stmt->execute([
    'id' => $id
]);

header('Location: trash.php');