<?php
$page_title = 'Admin Login';
require_once '../common/config.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login</title><script src="https://cdn.tailwindcss.com"></script><style>body { background-color: #1a1a1a; }</style></head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-sm p-8 space-y-6 bg-gray-900 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold text-red-600 text-center">AnimeSea Admin</h1>
        <?php if ($error): ?><p class="text-red-400 bg-red-900/50 p-3 rounded-md text-sm"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST" action="login.php" class="space-y-4">
            <div><label for="username" class="text-sm text-gray-300">Username</label><input type="text" name="username" id="username" required class="mt-1 w-full p-2 bg-gray-800 border border-gray-600 rounded-md"></div>
            <div><label for="password" class="text-sm text-gray-300">Password</label><input type="password" name="password" id="password" required class="mt-1 w-full p-2 bg-gray-800 border border-gray-600 rounded-md"></div>
            <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 rounded-md font-bold">Login</button>
        </form>
    </div>
</body></html>