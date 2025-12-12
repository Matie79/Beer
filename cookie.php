<?php
require 'Database.php';

$db = new Database();
$conn = $db->connect();

// Cookie uitlezen
if (!isset($_COOKIE['user_id'])) {
    echo json_encode(["error" => "No user cookie set."]);
    exit;
}
$user_id = $_COOKIE['user_id'];

// Gegevens binnenhalen
$beer_id = intval($_POST['beer_id']);

// Check of al geliked
$checkQuery = "SELECT * FROM user_likes WHERE cookie_id = ? AND beer_id = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param("si", $user_id, $beer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Al geliked
    echo json_encode(["success" => false, "message" => "Je hebt dit bier al geliked!"]);
} else {
    // Nog niet geliked, nu toevoegen
    $insertQuery = "INSERT INTO user_likes (cookie_id, beer_id) VALUES (?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("si", $user_id, $beer_id);
    if ($stmt->execute()) {
        // Likes in beers tabel verhogen
        $updateQuery = "UPDATE beers SET likes = likes + 1 WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("i", $beer_id);
        $stmt->execute();

        echo json_encode(["success" => true, "message" => "Like toegevoegd!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Er ging iets mis!"]);
    }
}
?>
