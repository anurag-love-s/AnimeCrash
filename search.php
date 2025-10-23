<?php
$page_title = 'Search';
require_once 'common/header.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$local_results = [];
$live_results = [];

if (!empty($query)) {
    // 1. Search local database
    $stmt = $pdo->prepare("SELECT * FROM animes WHERE title LIKE ? ORDER BY title");
    $stmt->execute(["%$query%"]);
    $local_results = $stmt->fetchAll();

    // 2. Search Consumet API for live results
    $api_url = CONSUMET_API_URL . "/anime/gogoanime/" . urlencode($query);
    $api_response = @file_get_contents($api_url);
    $api_data = $api_response ? json_decode($api_response, true) : null;
    $live_results = isset($api_data['results']) ? $api_data['results'] : [];
}
?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Search</h1>
    <form action="search.php" method="GET" class="flex gap-2 mb-8">
        <input type="search" name="q" placeholder="Search for an anime..." value="<?php echo htmlspecialchars($query); ?>" required class="flex-grow px-4 py-2 bg-gray-800 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
        <button type="submit" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-md">
            <i class="fas fa-search"></i>
        </button>
    </form>

    <?php if (!empty($query)): ?>
        <!-- Local Results -->
        <?php if (!empty($local_results)): ?>
        <div class="mb-8">
            <h2 class="text-xl font-bold text-white mb-4">Results from <?php echo SITE_NAME; ?></h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <?php foreach ($local_results as $anime): ?>
                <a href="anime_details.php?id=<?php echo $anime['id']; ?>" class="group">
                    <div class="relative rounded-lg overflow-hidden aspect-[2/3] transition-transform duration-300 group-hover:scale-105">
                        <img src="<?php echo htmlspecialchars($anime['poster_url']); ?>" alt="<?php echo htmlspecialchars($anime['title']); ?>" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="mt-2 text-sm text-gray-200 group-hover:text-red-500 truncate"><?php echo htmlspecialchars($anime['title']); ?></h3>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Live Web Results -->
        <?php if (!empty($live_results)): ?>
        <div>
            <h2 class="text-xl font-bold text-white mb-4">Live Results from the Web</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <?php foreach ($live_results as $anime): ?>
                <a href="live_details.php?api_id=<?php echo urlencode($anime['id']); ?>" class="group">
                    <div class="relative rounded-lg overflow-hidden aspect-[2/3] transition-transform duration-300 group-hover:scale-105">
                        <img src="<?php echo htmlspecialchars($anime['image']); ?>" alt="<?php echo htmlspecialchars($anime['title']); ?>" class="w-full h-full object-cover">
                         <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="mt-2 text-sm text-gray-200 group-hover:text-red-500 truncate"><?php echo htmlspecialchars($anime['title']); ?></h3>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (empty($local_results) && empty($live_results)): ?>
            <div class="text-center py-10">
                <i class="fas fa-search text-4xl text-gray-600"></i>
                <h2 class="mt-4 text-xl font-semibold">No results found for "<?php echo htmlspecialchars($query); ?>"</h2>
                <p class="text-gray-400 mt-2">Try searching for something else.</p>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center py-16">
            <i class="fas fa-arrow-up text-4xl text-gray-600"></i>
            <h2 class="mt-4 text-xl font-semibold">Start by searching for an anime</h2>
            <p class="text-gray-400 mt-2">Find your favorite shows from our database or the web.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'common/bottom.php'; ?>