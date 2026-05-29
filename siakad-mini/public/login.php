<?php
require_once '../src/Auth.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(Auth::login($username,$password)){
        header('Location: index.php');
        exit;
    }else{
        $error = 'Login gagal';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
</head>
<body>

<h2>Sistem Informasi Manajemen Dosen & Mata Kuliah</h2>

<?php if($error): ?>
<p><?= htmlspecialchars($error,ENT_QUOTES,'UTF-8') ?></p>
<?php endif; ?>

<form method="POST">

    <input type="text" name="username" placeholder="Username">

    <br><br>

    <input type="password" name="password" placeholder="Password">

    <br><br>

    <button type="submit">Login</button>

</form>

</body>
</html>