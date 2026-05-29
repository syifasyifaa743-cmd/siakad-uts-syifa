<?php
require_once '../src/Auth.php';
require_once '../src/DosenRepository.php';

Auth::check();

if(!Auth::isAdmin()){
    die('Akses ditolak');
}

$id = (int)$_GET['id'];

$repo = new DosenRepository();
$repo->softDelete($id);

header('Location: index.php');