<?php

session_start();

require_once __DIR__ . '/../config/database.php';

class Auth {

    public static function login($username, $password){

        $pdo = Database::connect();

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE username = :username"
        );

        $stmt->execute([
            'username' => $username
        ]);

        $user = $stmt->fetch();

    if($user && md5($password) == $user['password_hash']){
            $_SESSION['user'] = $user;

            return true;
        }

        return false;
    }

    public static function check(){

    if(!isset($_SESSION['user'])){

        header('Location: login.php');
        exit;
    }
}

public static function isAdmin(){

    return isset($_SESSION['user']) &&
           $_SESSION['user']['role'] == 'admin';
    }

public static function logout(){

    session_destroy();

    header('Location: login.php');
    exit;
    }
}