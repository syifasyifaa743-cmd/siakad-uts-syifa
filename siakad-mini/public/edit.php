<?php
require_once '../src/Auth.php';
require_once '../src/DosenRepository.php';

Auth::check();

$repo = new DosenRepository();

$id = (int)$_GET['id'];
$data = $repo->find($id);

if($_SERVER['REQUEST_METHOD']==='POST'){

    $update = [
        'nama'=>trim($_POST['nama']),
        'email'=>trim($_POST['email']),
        'program_studi'=>trim($_POST['program_studi']),
        'status'=>trim($_POST['status'])
    ];

    $repo->update($id,$update);

    header('Location: index.php');
    exit;
}
?>

<form method="POST">

<input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>">
<br><br>

<input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>">
<br><br>

<button type="submit">Update</button>

</form>
