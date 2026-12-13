<?php
function getPDO() {
    $host = 'localhost';
    $dbname = 'basket_coach';
    $user = 'root';
    $pass = '$iutinfo';

    try {
        $linkpdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        return $linkpdo;
    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
}