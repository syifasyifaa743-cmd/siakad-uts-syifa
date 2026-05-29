<?php
require_once '../src/Auth.php';
require_once '../src/DosenRepository.php';
require_once '../src/Validator.php';

Auth::check();

if(!Auth::isAdmin()){
    die('Akses ditolak');
}

$repo = new DosenRepository();
$errors = [];

if($_SERVER['REQUEST_METHOD']==='POST'){

    $data = [
        'nidn' => trim($_POST['nidn']),
        'nama' => trim($_POST['nama']),
        'email' => trim($_POST['email']),
        'program_studi' => trim($_POST['program_studi']),
        'status' => trim($_POST['status'])
    ];

    $errors = Validator::validateDosen($data);

    $foto = null;

    if(isset($_FILES['foto']) && $_FILES['foto']['error']===0){

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['foto']['tmp_name']);

        $allowed = ['image/jpeg','image/png','image/webp'];

        if(in_array($mime,$allowed,true)){

            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto = sha1(uniqid()) . '.' . $ext;

            move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                '../uploads/' . $foto
            );
        }
    }

    if(empty($errors)){

        $data['foto'] = $foto;

        $repo->create($data);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Tambah Dosen</h1>

<?php foreach($errors as $e): ?>
<p><?= htmlspecialchars($e,ENT_QUOTES,'UTF-8') ?></p>
<?php endforeach; ?>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="nidn" placeholder="NIDN">

    <br><br>

    <input type="text" name="nama" placeholder="Nama Dosen">

    <br><br>

    <input type="email" name="email" placeholder="Email">

    <br><br>

    <select name="program_studi">
        <option>Teknik Informatika</option>
        <option>Sistem Informasi</option>
        <option>Teknik Elektro</option>
    </select>

    <br><br>

    <select name="status">
        <option value="aktif">Aktif</option>
        <option value="nonaktif">Nonaktif</option>
    </select>

    <br><br>

    <input type="file" name="foto">

    <br><br>

    <button type="submit">Simpan</button>

</form>

</body>
</html>