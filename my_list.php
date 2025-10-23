<?php
$page_title = 'My List';
require_once 'common/header.php';

// Protect page
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

// Fetch animes from user's list
$stmt = $pdo->prepare("
    SELECT a.* 
    FROM animes a
    JOIN my_list ml ON a.id = ml.anime_id
    WHERE ml.user_id = ?
    ORDER BY ml.added_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$my_animes = $stmt->fetchAll();
?>

<h1 class="text-2xl font-bold mb-6">My Watchlist</h1>

<?php if (count($my_animes) > 0): ?>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
    <?php foreach ($my_animes as $anime): ?>
    <a href="anime_details.php?id=<?php echo $anime['id']; ?>" class="group">
        <div class="relative rounded-lg overflow-hidden aspect-[2/3] transition-transform duration-300 group-hover:scale-105">
            <img src="<?php echo htmlspecialchars($anime['poster_url']); ?>" alt="<?php echo htmlspecialchars($anime['title']); ?>" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
            <div class="badge badge-hd">HD</div>
            <div class="badge badge-pg">PG-13</div>
            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-black/60">
                <i class="fas fa-play-circle text-white text-5xl"></i>
            </div>
        </div>
        <h3 class="mt-2 text-sm text-gray-200 group-hover:text-red-500 truncate"><?php echo htmlspecialchars($anime['title']); ?></h3>
    </a>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="text-center py-16">
    <i class="fas fa-bookmark text-5xl text-gray-600"></i>
    <h2 class="mt-4 text-xl font-semibold">Your list is empty.</h2>
    <p class="text-gray-400 mt-2">Add shows to your list to see them here.</p>
    <a href="index.php" class="mt-6 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-5 rounded-md">Browse Anime</a>
</div>
<?php endif; ?>

<?php require_once 'common/bottom.php'; ?>