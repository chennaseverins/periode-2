<?php
require_once __DIR__ . "/includes/db.php";

$aantalProducten = (int) $pdo->query("SELECT COUNT(*) FROM producten")->fetchColumn();
echo "Er staan " . $aantalProducten . " producten in de database.";