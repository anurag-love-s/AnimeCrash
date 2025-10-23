<?php
require_once 'common/config.php';

if (!isset($_GET['api_id'])) {
    header("Location: search.php");
    exit();
}

$api_id = $_GET['api_id'];

// Fetch live details directly from the API
$api_url = CONSUMET_API_URL . "/anime/gogoanime/info/" . urlencode($api_id);
$api_response = @file_get_contents($api_url);
$anime = $api_response ? json_decode($api_response, true) : null;

if (!$anime) {
    die("Could not fetch anime details from the API.");
}

$page_title = htmlspecialchars($anime['title']);
require_once 'common/header.php';

$episodes = isset($anime['episodes']) ? $anime['episodes'] : [];
?>

<div class="md:flex md:space-x-8">
    <!-- Left Column: Poster -->
    <div class="md:w-1/3 flex-shrink-0">
        <img src="<?php echo htmlspecialchars($anime['image']); ?>" alt="<?php echo htmlspecialchars($anime['title']); ?>" class="rounded-lg w-full">
         <p class="text-center text-sm text-gray-500 mt-2 italic">Note: This is a live result and is not in the site database.</p>
    </div>

    <!-- Right Column: Details & Episodes -->
    <div class="md:w-2/3 mt-6 md:mt-0">
        <h1 class="text-3xl font-bold"><?php echo htmlspecialchars($anime['title']); ?></h1>
        <div class="flex items-center space-x-4 mt-2 text-gray-400 text-sm flex-wrap">
            <span><?php echo htmlspecialchars($anime['releaseDate'] ?? 'N/A'); ?></span>
            <span>&bull;</span>
            <span><?php echo htmlspecialchars($anime['status'] ?? 'Unknown'); ?></span>
            <?php if(!empty($anime['genres'])): ?>
                <span>&bull;</span>
                <span><?php echo implode(', ', array_map('htmlspecialchars', $anime['genres'])); ?></span>
            <?php endif; ?>
        </div>
        <p class="mt-4 text-gray-300 leading-relaxed"><?php echo nl2br(htmlspecialchars($anime['description'])); ?></p>
        
        <!-- Episode List -->
        <div class="mt-8">
            <h2 class="text-2xl font-bold mb-4">Episodes</h2>
            <div class="bg-gray-900/50 rounded-lg max-h-80 overflow-y-auto">
                <?php if (!empty($episodes)): ?>
                    <?php foreach ($episodes as $episode): ?>
                        <a href="watch.php?ep_id=<?php echo urlencode($episode['id']); ?>&api_id=<?php echo urlencode($api_id); ?>" class="block p-4 border-b border-gray-800 hover:bg-gray-800/70 transition-colors">
                            <span class="text-red-500 font-semibold">Episode <?php echo htmlspecialchars($episode['number']); ?></span>
                            <span class="text-gray-300 block text-sm mt-1">Watch Now</span>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="p-4 text-gray-400">Could not find any episodes.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'common/bottom.php'; ?>