<?php
$page_title = 'Import Anime';
require_once __DIR__ . '/common/header.php';

$query = $_GET['q'] ?? '';
$results = [];

if ($query) {
    $api_url = CONSUMET_API_URL . "/anime/gogoanime/" . urlencode($query);
    $api_response = @file_get_contents($api_url);
    $api_data = $api_response ? json_decode($api_response, true) : null;
    $results = $api_data['results'] ?? [];
}
?>

<h1 class="text-3xl font-bold mb-6">Step 1: Search for Anime to Import</h1>
<form method="GET" class="flex gap-2 mb-8">
    <input type="search" name="q" placeholder="e.g., Jujutsu Kaisen" value="<?php echo htmlspecialchars($query); ?>" required class="flex-grow p-3 bg-gray-800 border border-gray-600 rounded-md">
    <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 font-bold rounded-md">Search</button>
</form>

<?php if ($query && empty($results)): ?>
    <p class="text-center text-gray-400">No results found from the API.</p>
<?php endif; ?>

<?php if (!empty($results)): ?>
<h2 class="text-2xl font-bold mb-4">API Search Results</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($results as $item): ?>
    <div class="bg-gray-800 rounded-lg overflow-hidden flex flex-col">
        <img src="<?php echo htmlspecialchars($item['image']); ?>" class="w-full h-48 object-cover">
        <div class="p-4 flex flex-col flex-grow">
            <h3 class="font-bold text-lg"><?php echo htmlspecialchars($item['title']); ?></h3>
            <p class="text-sm text-gray-400">Release: <?php echo htmlspecialchars($item['releaseDate']); ?></p>
            <div class="flex-grow"></div>
            <form action="manage_anime.php" method="POST" class="mt-4">
                <input type="hidden" name="action" value="import_step_2">
                <input type="hidden" name="title" value="<?php echo htmlspecialchars($item['title']); ?>">
                <input type="hidden" name="image" value="<?php echo htmlspecialchars($item['image']); ?>">
                <input type="hidden" name="api_id" value="<?php echo htmlspecialchars($item['id']); ?>">
                <button type="submit" class="w-full py-2 bg-green-600 hover:bg-green-700 rounded-md font-bold">
                    <i class="fas fa-plus mr-2"></i> Add to Site
                </button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/common/bottom.php'; ?>