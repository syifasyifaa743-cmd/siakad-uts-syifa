<?php

require_once '../src/Auth.php';
require_once '../config/database.php';

Auth::check();

$pdo = Database::connect();

$data = $pdo->query(
    "SELECT * FROM dosen
     WHERE deleted_at IS NOT NULL
     ORDER BY id DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Trash Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Trash Dosen</h1>

<a href="index.php">Kembali</a>

<table>

<tr>
    <th>NIDN</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php foreach($data as $d): ?>

<tr>

    <td><?= $d['nidn'] ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['email'] ?></td>
    <td><?= $d['status'] ?></td>

    <td>
        <a href="restore.php?id=<?= $d['id'] ?>">
            Restore
        </a>
    </td>

</tr>

<?php endforeach; ?>

</table>

</body>
</html>