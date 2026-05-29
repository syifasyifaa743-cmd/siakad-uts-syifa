<?php
require_once '../src/Auth.php';
require_once '../src/DosenRepository.php';

Auth::check();

$repo = new DosenRepository();

$search = $_GET['search'] ?? '';

$data = $repo->all($search);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Data Dosen</h1>

<a href="create.php">Tambah Dosen</a>
<a href="trash.php">Trash</a>
<a href="dashboard.php">Dashboard</a>
<a href="export.php">Export CSV</a>
<a href="logout.php">Logout</a>

<form method="GET">
    <input type="text" name="search" placeholder="Cari dosen">
    <button type="submit">Cari</button>
</form>

<table border="1" cellpadding="10">
    <tr>
        <th>NIDN</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Prodi</th>
        <th>Status</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

     <?php foreach($data as $d): ?>
    <tr>
        <td><?= htmlspecialchars($d['nidn'],ENT_QUOTES,'UTF-8') ?></td>
        <td><?= htmlspecialchars($d['nama'],ENT_QUOTES,'UTF-8') ?></td>
        <td><?= htmlspecialchars($d['email'],ENT_QUOTES,'UTF-8') ?></td>
        <td><?= htmlspecialchars($d['program_studi'],ENT_QUOTES,'UTF-8') ?></td>
        <td><?= htmlspecialchars($d['status'],ENT_QUOTES,'UTF-8') ?></td>
        <td>
            <?php if($d['foto']): ?>
                <img src="../uploads/<?= htmlspecialchars($d['foto']) ?>" width="80">
            <?php endif; ?>
        </td>
        <td>
            <a href="edit.php?id=<?= $d['id'] ?>">Edit</a>
            <?php if(Auth::isAdmin()): ?>
                <a href="delete.php?id=<?= $d['id'] ?>">Delete</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
