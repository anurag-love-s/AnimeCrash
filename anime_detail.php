<?php
require_once 'common/config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$anime_id = intval($_GET['id']);

// Fetch anime details from local DB
$stmt = $pdo->prepare("SELECT a.*, c.name AS category_name FROM animes a LEFT JOIN categories c ON a.category_id = c.id WHERE a.id = ?");
$stmt->execute([$anime_id]);
$anime = $stmt->fetch();

if (!$anime) {
    // Or redirect to a 404 page
    die("Anime not found.");
}

$page_title = htmlspecialchars($anime['title']);
require_once 'common/header.php';

// Use the API to get the episode list
$api_id = $anime['episode_api_id'];
$api_url = CONSUMET_API_URL . "/anime/gogoanime/info/" . urlencode($api_id);
$api_response = @file_get_contents($api_url);
$episodes_data = $api_response ? json_decode($api_response, true) : null;
$episodes = isset($episodes_data['episodes']) ? $episodes_data['episodes'] : [];

// Check if this anime is in the user's list
$in_my_list = false;
if (is_logged_in()) {
    $stmt_list = $pdo->prepare("SELECT 1 FROM my_list WHERE user_id = ? AND anime_id = ?");
    $stmt_list->execute([$_SESSION['user_id'], $anime_id]);
    $in_my_list = $stmt_list->fetchColumn();
}
?>

<div class="md:flex md:space-x-8">
    <!-- Left Column: Poster & Actions -->
    <div class="md:w-1/3 flex-shrink-0">
        <img src="<?php echo htmlspecialchars($anime['poster_url']); ?>" alt="<?php echo htmlspecialchars($anime['title']); ?>" class="rounded-lg w-full">
        
        <form action="my_list_action.php" method="post" class="mt-4">
            <input type="hidden" name="anime_id" value="<?php echo $anime_id; ?>">
            <button type="submit" name="action" value="<?php echo $in_my_list ? 'remove' : 'add'; ?>" class="w-full text-white font-bold py-3 px-4 rounded-md transition-colors <?php echo $in_my_list ? 'bg-gray-700 hover:bg-gray-600' : 'bg-red-600 hover:bg-red-700'; ?>">
                <i class="fas <?php echo $in_my_list ? 'fa-check' : 'fa-plus'; ?> mr-2"></i>
                <?php echo $in_my_list ? 'In My List' : 'Add to My List'; ?>
            </button>
        </form>
    </div>

    <!-- Right Column: Details & Episodes -->
    <div class="md:w-2/3 mt-6 md:mt-0">
        <h1 class="text-3xl font-bold"><?php echo htmlspecialchars($anime['title']); ?></h1>
        <div class="flex items-center space-x-4 mt-2 text-gray-400 text-sm">
            <span><?php echo htmlspecialchars($anime['release_year'] ?? 'N/A'); ?></span>
            <span>&bull;</span>
            <span><?php echo htmlspecialchars($anime['status'] ?? 'Unknown'); ?></span>
            <span>&bull;</span>
            <span class="border border-gray-500 px-2 py-0.5 rounded"><?php echo htmlspecialchars($anime['category_name'] ?? 'Uncategorized'); ?></span>
        </div>
        <p class="mt-4 text-gray-300 leading-relaxed"><?php echo nl2br(htmlspecialchars($anime['description'])); ?></p>
        
        <!-- Episode List -->
        <div class="mt-8">
            <h2 class="text-2xl font-bold mb-4">Episodes</h2>
            <div class="bg-gray-900/50 rounded-lg max-h-80 overflow-y-auto">
                <?php if (!empty($episodes)): ?>
                    <?php foreach ($episodes as $episode): ?>
                        <a href="watch.php?ep_id=<?php echo urlencode($episode['id']); ?>&anime_id=<?php echo $anime_id; ?>" class="block p-4 border-b border-gray-800 hover:bg-gray-800/70 transition-colors">
                            <span class="text-red-500 font-semibold">Episode <?php echo htmlspecialchars($episode['number']); ?></span>
                            <span class="text-gray-300 block text-sm mt-1">Watch Now</span>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="p-4 text-gray-400">Could not fetch episode list at this time.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'common/bottom.php'; ?>