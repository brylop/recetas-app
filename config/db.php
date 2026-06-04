<?php
class Database {
    public static function conectar() {
        $host = "localhost";
        $db_name = "recetas_db";
        $username = "root";
        $password = ""; // Por defecto en Laragon es vacío
        $conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name, $username, $password);
        $conn->exec("set names utf8");
        return $conn;
    }
}
?>