<?php
$page_title = 'My Profile';
require_once 'common/header.php';

// Protect page: redirect if not logged in
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    // This case should rarely happen if session is managed correctly
    header("Location: logout.php");
    exit();
}
?>

<div class="max-w-2xl mx-auto">
    <div class="bg-gray-900/50 p-6 rounded-lg text-center">
        <i class="fas fa-user-circle text-6xl text-red-500"></i>
        <h1 class="mt-4 text-3xl font-bold"><?php echo htmlspecialchars($user['username']); ?></h1>
        <p class="text-gray-400"><?php echo htmlspecialchars($user['email']); ?></p>
        <p class="text-sm text-gray-500 mt-2">Member since <?php echo date("F j, Y", strtotime($user['created_at'])); ?></p>
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-bold mb-4">Account Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="my_list.php" class="bg-gray-800 hover:bg-gray-700 p-4 rounded-lg flex items-center transition-colors">
                <i class="fas fa-bookmark text-red-500 text-2xl w-12 text-center"></i>
                <span class="ml-4 font-semibold">View My List</span>
            </a>
            <a href="logout.php" class="bg-gray-800 hover:bg-gray-700 p-4 rounded-lg flex items-center transition-colors">
                <i class="fas fa-sign-out-alt text-red-500 text-2xl w-12 text-center"></i>
                <span class="ml-4 font-semibold">Logout</span>
            </a>
        </div>
    </div>
</div>

<?php require_once 'common/bottom.php'; ?>