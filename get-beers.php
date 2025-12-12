<?php
require 'database.php';

$db = new Database();
$conn = $db->getConnection();

$result = $conn->query("SELECT * FROM beers ORDER BY like_count DESC");
// $query = "SELECT * FROM beers ORDER BY like_count DESC, name ASC";

$beers = [];
while ($row = $result->fetch_assoc()) {
    $beers[] = $row;
}
header('Content-Type: application/json');
echo json_encode($beers);
// echo var_dump; 