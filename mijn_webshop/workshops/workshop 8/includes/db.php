<?php
$databasePath = __DIR__ . "/../producten.sqlite";
$pdo = new PDO("sqlite:" . $databasePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS producten (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        naam TEXT NOT NULL
    )"
);
