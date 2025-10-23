<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/common/header.php';
// Fetch stats
$total_animes = $pdo->query("SELECT count(*) FROM animes")->fetchColumn();
$total_users = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
$total_categories = $pdo->query("SELECT count(*) FROM categories")->fetchColumn();
?>

<h1 class="text-3xl font-bold mb-6">Dashboard</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-gray-800 p-6 rounded-lg text-center">
        <i class="fas fa-video text-4xl text-red-500"></i>
        <p class="text-5xl font-bold mt-4"><?php echo $total_animes; ?></p>
        <p class="text-gray-400">Total Animes</p>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg text-center">
        <i class="fas fa-users text-4xl text-red-500"></i>
        <p class="text-5xl font-bold mt-4"><?php echo $total_users; ?></p>
        <p class="text-gray-400">Total Users</p>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg text-center">
        <i class="fas fa-tags text-4xl text-red-500"></i>
        <p class="text-5xl font-bold mt-4"><?php echo $total_categories; ?></p>
        <p class="text-gray-400">Total Categories</p>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>