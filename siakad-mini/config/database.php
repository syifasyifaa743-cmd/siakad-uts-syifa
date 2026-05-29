<?php

class Database {

    private static $pdo = null;

    public static function connect(){

        if(self::$pdo === null){

            $dsn = "mysql:host=localhost;dbname=siakad_mini;charset=utf8mb4";

            self::$pdo = new PDO(
                $dsn,
                'root',
                ''
            );
        }

        return self::$pdo;
    }
}