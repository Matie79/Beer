<?php
require 'Database.php';

$db = new Database();
$result = $db->query("SELECT * FROM beers ORDER BY like_count DESC LIMIT 3");

$topBeers = [];
while ($row = $result->fetch_assoc()) {
    $topBeers[] = $row;
}

header('Content-Type: application/json');
echo json_encode($topBeers);