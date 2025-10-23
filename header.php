<?php
require_once '../common/config.php';

// Admin session check
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id']) && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Admin' : 'AnimeSea Admin'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #1a1a1a; color: #f1f1f1; }
    </style>
</head>
<body class="flex">
    <?php if (isset($_SESSION['admin_id'])): ?>
    <aside class="w-64 bg-gray-900 text-white p-4 flex-shrink-0 min-h-screen">
        <h1 class="text-2xl font-bold text-red-600 mb-8 text-center">AnimeSea Admin</h1>
        <nav class="space-y-2">
            <a href="index.php" class="flex items-center p-2 rounded-md hover:bg-red-600/50"><i class="fas fa-tachometer-alt w-6 mr-3"></i>Dashboard</a>
            <a href="animes.php" class="flex items-center p-2 rounded-md hover:bg-red-600/50"><i class="fas fa-list w-6 mr-3"></i>Manage Animes</a>
            <a href="scraper.php" class="flex items-center p-2 rounded-md hover:bg-red-600/50"><i class="fas fa-search-plus w-6 mr-3"></i>Import Anime</a>
            <a href="../logout.php?admin=1" class="flex items-center p-2 rounded-md hover:bg-red-600/50"><i class="fas fa-sign-out-alt w-6 mr-3"></i>Logout</a>
        </nav>
    </aside>
    <?php endif; ?>
    <div class="flex-grow p-6">