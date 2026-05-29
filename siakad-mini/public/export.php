<?php
require_once '../src/Auth.php';
require_once '../config/database.php';

Auth::check();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="dosen.csv"');

$output = fopen('php://output','w');

fputcsv($output,['NIDN','Nama','Email']);

$pdo = Database::connect();
$data = $pdo->query("SELECT * FROM dosen WHERE deleted_at IS NULL")
            ->fetchAll();

foreach($data as $d){
    fputcsv($output,[
        $d['nidn'],
        $d['nama'],
        $d['email']
    ]);
}

fclose($output);