<?php
$page_title = 'Manage Animes';
require_once __DIR__ . '/common/header.php';
// Handle Deletion
if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM animes WHERE id = ?");
    $stmt->execute([$delete_id]);
    // Optionally add a success message
}

// Fetch all animes from DB
$animes = $pdo->query("SELECT a.*, c.name as category_name FROM animes a LEFT JOIN categories c ON a.category_id = c.id ORDER BY a.id DESC")->fetchAll();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Manage Animes</h1>
    <a href="scraper.php" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md"><i class="fas fa-plus mr-2"></i>Add New Anime</a>
</div>

<div class="bg-gray-800 rounded-lg overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-900">
            <tr>
                <th class="p-4">Poster</th>
                <th class="p-4">Title</th>
                <th class="p-4">Category</th>
                <th class="p-4">Year</th>
                <th class="p-4">API ID</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($animes as $anime): ?>
            <tr class="border-b border-gray-700 hover:bg-gray-700/50">
                <td class="p-2"><img src="<?php echo htmlspecialchars($anime['poster_url']); ?>" class="w-12 h-16 object-cover rounded-sm"></td>
                <td class="p-4 font-semibold"><?php echo htmlspecialchars($anime['title']); ?></td>
                <td class="p-4 text-gray-400"><?php echo htmlspecialchars($anime['category_name'] ?? 'N/A'); ?></td>
                <td class="p-4 text-gray-400"><?php echo htmlspecialchars($anime['release_year'] ?? 'N/A'); ?></td>
                <td class="p-4 text-gray-500 text-xs"><?php echo htmlspecialchars($anime['episode_api_id']); ?></td>
                <td class="p-4">
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this anime?');">
                        <input type="hidden" name="delete_id" value="<?php echo $anime['id']; ?>">
                        <button type="submit" class="text-red-500 hover:text-red-400"><i class="fas fa-trash"></i> Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>