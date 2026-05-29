<?php
require_once '../src/Auth.php';
require_once '../config/database.php';

Auth::check();

$pdo = Database::connect();

$total = $pdo->query("SELECT COUNT(*) FROM dosen WHERE deleted_at IS NULL")
             ->fetchColumn();

$aktif = $pdo->query("SELECT COUNT(*) FROM dosen WHERE status='aktif'")
             ->fetchColumn();

$nonaktif = $pdo->query("SELECT COUNT(*) FROM dosen WHERE status='nonaktif'")
             ->fetchColumn();
?>

<h1>Dashboard</h1>

<p>Total Dosen: <?= $total ?></p>
<p>Dosen Aktif: <?= $aktif ?></p>
<p>Dosen Nonaktif: <?= $nonaktif ?></p>