<?php
require_once __DIR__ . '/common/header.php';
$message = '';
$error = '';

// --- ACTION: IMPORT FROM SCRAPER (Step 2) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import_step_2') {
    $api_id = $_POST['api_id'] ?? '';
    if (empty($api_id)) {
        $error = "API ID was missing. Cannot import.";
    } else {
        // Check if this anime already exists by API ID
        $stmt_check = $pdo->prepare("SELECT id FROM animes WHERE episode_api_id = ?");
        $stmt_check->execute([$api_id]);
        if ($stmt_check->fetch()) {
            $error = "This anime has already been imported.";
        } else {
            // It's new, so fetch detailed info from the API
            $info_api_url = CONSUMET_API_URL . "/anime/gogoanime/info/" . urlencode($api_id);
            $info_response = @file_get_contents($info_api_url);
            $details = $info_response ? json_decode($info_response, true) : null;

            if (!$details) {
                $error = "Could not fetch detailed information from the API for ID: $api_id";
            } else {
                // Try to match genre to a local category
                $category_id = null;
                if (!empty($details['genres'])) {
                    $genres = $details['genres'];
                    $placeholders = rtrim(str_repeat('?,', count($genres)), ',');
                    $stmt_cat = $pdo->prepare("SELECT id FROM categories WHERE name IN ($placeholders) LIMIT 1");
                    $stmt_cat->execute($genres);
                    $category = $stmt_cat->fetch();
                    if ($category) {
                        $category_id = $category['id'];
                    }
                }

                // Insert into database
                $sql = "INSERT INTO animes (title, description, poster_url, release_year, status, category_id, episode_api_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt_insert = $pdo->prepare($sql);
                $stmt_insert->execute([
                    $details['title'] ?? 'Untitled',
                    $details['description'] ?? '',
                    $details['image'] ?? '',
                    $details['releaseDate'] ?? null,
                    $details['status'] ?? null,
                    $category_id,
                    $api_id
                ]);
                $message = "Successfully imported '" . htmlspecialchars($details['title']) . "'.";
            }
        }
    }
}

// Display feedback and redirect
?>
<div class="max-w-2xl mx-auto text-center">
    <?php if ($message): ?>
        <div class="p-4 bg-green-800/50 border border-green-600 text-green-300 rounded-md">
            <i class="fas fa-check-circle mr-2"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
         <div class="p-4 bg-red-800/50 border border-red-600 text-red-300 rounded-md">
            <i class="fas fa-exclamation-triangle mr-2"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="mt-6">
        <a href="scraper.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">Import Another</a>
        <a href="animes.php" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md">View All Animes</a>
    </div>
</div>

<script>
    // Optional: Redirect after a few seconds
    setTimeout(function() {
        // window.location.href = 'animes.php';
    }, 5000);
</script>

<?php require_once __DIR__ . '/common/bottom.php'; ?>