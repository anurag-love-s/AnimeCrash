<?php
// Simple Installation Script for AnimeSea

// --- Database Configuration ---
$db_host = '127.0.0.1';
$db_name = 'animesea';
$db_user = 'root';
$db_pass = 'root'; // Use your MySQL root password if you have one

// --- Installation Logic ---
$message = '';
try {
    // 1. Connect to MySQL Server
    $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Create the Database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $message .= "Database 'animesea' created or already exists.<br>";

    // 3. Select the new database
    $pdo->exec("USE `$db_name`");
    $message .= "Switched to database 'animesea'.<br>";

    // 4. Create Tables
    $sql_commands = [
        "DROP TABLE IF EXISTS `my_list`, `animes`, `categories`, `users`, `admin`;",

        "CREATE TABLE `admin` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(50) NOT NULL,
          `password` varchar(255) NOT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

        "CREATE TABLE `users` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(50) NOT NULL,
          `email` varchar(100) NOT NULL,
          `password` varchar(255) NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `username` (`username`),
          UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

        "CREATE TABLE `categories` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `name` varchar(100) NOT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `name` (`name`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

        "CREATE TABLE `animes` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `title` varchar(255) NOT NULL,
          `description` text DEFAULT NULL,
          `poster_url` varchar(255) DEFAULT NULL,
          `release_year` int(4) DEFAULT NULL,
          `status` varchar(50) DEFAULT NULL,
          `category_id` int(11) DEFAULT NULL,
          `episode_api_id` varchar(255) NOT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `category_id` (`category_id`),
          CONSTRAINT `animes_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

        "CREATE TABLE `my_list` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `user_id` int(11) NOT NULL,
          `anime_id` int(11) NOT NULL,
          `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          UNIQUE KEY `user_anime_unique` (`user_id`,`anime_id`),
          KEY `user_id` (`user_id`),
          KEY `anime_id` (`anime_id`),
          CONSTRAINT `my_list_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
          CONSTRAINT `my_list_ibfk_2` FOREIGN KEY (`anime_id`) REFERENCES `animes` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    ];

    foreach ($sql_commands as $command) {
        $pdo->exec($command);
    }
    $message .= "All tables created successfully.<br>";

    // 5. Pre-populate Categories
    $categories = ['Top Airing', 'Most Popular', 'Action', 'Adventure', 'Comedy', 'Drama', 'Fantasy', 'Romance', 'Sci-Fi', 'Slice of Life'];
    $stmt = $pdo->prepare("INSERT INTO `categories` (name) VALUES (?) ON DUPLICATE KEY UPDATE name=name;");
    foreach ($categories as $category) {
        $stmt->execute([$category]);
    }
    $message .= "Categories pre-populated.<br>";

    // 6. Create Default Admin User
    $admin_user = 'admin';
    $admin_pass = 'admin123';
    $hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO `admin` (username, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE password=VALUES(password);");
    $stmt->execute([$admin_user, $hashed_password]);
    $message .= "Default admin user created (<b>Username:</b> admin, <b>Password:</b> admin123).<br>";
    
    $message .= "<br><b>SUCCESS!</b> Installation is complete. Please delete this `install.php` file for security reasons.";

} catch (PDOException $e) {
    $message = "An error occurred: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnimeSea - Installation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #111;
            color: #eee;
        }
        .container {
            max-width: 800px;
            margin: 5rem auto;
            padding: 2rem;
            background-color: #1a1a1a;
            border: 1px solid #333;
            border-radius: 8px;
        }
        .logo {
            font-size: 2.5rem;
            font-weight: bold;
            color: #E50914;
        }
        .message {
            margin-top: 1.5rem;
            padding: 1rem;
            background-color: #222;
            border-left: 4px solid #E50914;
            line-height: 1.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="logo text-center">AnimeSea</h1>
        <h2 class="text-xl text-center text-gray-300 mt-2">One-Click Installer</h2>
        <div class="message">
            <p><?php echo $message; ?></p>
        </div>
    </div>
</body>
</html>