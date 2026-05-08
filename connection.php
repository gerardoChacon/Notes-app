<?php

$host = "127.0.0.1";
$database = "notes_app";
$user = "gchac";
$password = "gchac";

try {
    $conn = new PDO("pgsql:host=$host;dbname=$database", $user, $password);

} catch (PDOException $e) {
        die("PDO Connection error: " . $e->getMessage()); 
    }