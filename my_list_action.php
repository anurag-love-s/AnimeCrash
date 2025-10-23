<?php
require_once 'common/config.php';

// Action requires user to be logged in
if (!is_logged_in()) {
    // If not logged in, redirect to login page. Could add a message.
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['anime_id']) && is_numeric($_POST['anime_id'])) {
    $anime_id = intval($_POST['anime_id']);
    $user_id = $_SESSION['user_id'];
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        // Add to list, ignoring if it already exists
        $stmt = $pdo->prepare("INSERT IGNORE INTO my_list (user_id, anime_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $anime_id]);
    } elseif ($action === 'remove') {
        // Remove from list
        $stmt = $pdo->prepare("DELETE FROM my_list WHERE user_id = ? AND anime_id = ?");
        $stmt->execute([$user_id, $anime_id]);
    }
}

// Redirect back to the anime details page
$redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "anime_details.php?id=$anime_id";
header("Location: " . $redirect_url);
exit();
?>