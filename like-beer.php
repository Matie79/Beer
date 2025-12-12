<?php
require 'Database.php';

$db = new Database();
$conn = $db->getConnection();

// Check if user cookie is set
if (!isset($_COOKIE['user_id'])) {
    echo json_encode(["error" => "No user cookie set."]);
    exit;
}

$user_id = $_COOKIE['user_id'];
$beer_id = intval($_POST['beer_id']); // Ensure it matches POST

if ($beer_id <= 0) {
    echo json_encode(["success" => false, "message" => "Ongeldig bier ID."]);
    exit;
}
// Check if already liked
$checkQuery = "SELECT * FROM user_likes WHERE cookie_id = ? AND beer_id = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param("si", $user_id, $beer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Je hebt dit bier al geliked!"]);
    exit;
    }
    // Insert like
    $insertQuery = "INSERT INTO user_likes (cookie_id, beer_id) VALUES (?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("si", $user_id, $beer_id);
    
    if ($stmt->execute()) {
        // Increment likes count
        $updateQuery = "UPDATE beers SET like_count = like_count + 1 WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("i", $beer_id);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Like toegevoegd!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Er ging iets mis!"]);
    }
    } else {
        echo json_encode(["success" => false, "message" => "Fout bij het liken van het bier."]);
    }
?>
