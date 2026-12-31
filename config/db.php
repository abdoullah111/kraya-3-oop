<?php

function db()
{
    static $pdo = null;

    if ($pdo === null) {
        $servername = '127.0.0.1';
        $database = 'kraya';
        $username = 'root';
        $password = 'abdeSQL@2008';

        $pdo = new PDO(
            "mysql:host=$servername;dbname=$database;charset=utf8mb4",
            $username,
            $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    return $pdo;
}