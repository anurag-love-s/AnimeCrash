<?php
$page_title = 'Home';
require_once 'common/header.php';

// Fetch the most recently added anime for the hero banner
$stmt_hero = $pdo->query("SELECT * FROM animes ORDER BY created_at DESC LIMIT 1");
$hero_anime = $stmt_hero->fetch();

// Fetch categories and animes for each category
$stmt_cat = $pdo->query("SELECT * FROM categories ORDER BY FIELD(name, 'Top Airing', 'Most Popular') DESC, name ASC");
$categories = $stmt_cat->fetchAll();
?>

<!-- Hero Section -->
<?php if ($hero_anime): ?>
<div class="relative h-64 md:h-80 rounded-lg overflow-hidden -mt-4 -mx-4">
    <img src="<?php echo htmlspecialchars($hero_anime['poster_url']); ?>" alt="<?php echo htmlspecialchars($hero_anime['title']); ?>" class="w-full h-full object-cover blur-sm scale-110">
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute bottom-0 left-0 p-6">
        <h1 class="text-3xl md:text-4xl font-bold text-white"><?php echo htmlspecialchars($hero_anime['title']); ?></h1>
        <p class="text-gray-300 mt-2 max-w-lg text-sm hidden md:block"><?php echo htmlspecialchars(substr($hero_anime['description'], 0, 150)); ?>...</p>
        <a href="anime_details.php?id=<?php echo $hero_anime['id']; ?>" class="mt-4 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-md transition-transform duration-200 hover:scale-105">
            <i class="fas fa-play mr-2"></i> Watch Now
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Categories Section -->
<div class="mt-8 space-y-8">
    <?php foreach ($categories as $category): ?>
        <?php
        // Fetch animes for this category
        $stmt_animes = $pdo->prepare("SELECT * FROM animes WHERE category_id = ? ORDER BY id DESC LIMIT 10");
        $stmt_animes->execute([$category['id']]);
        $animes = $stmt_animes->fetchAll();

        if (count($animes) > 0):
        ?>
        <div>
            <h2 class="text-xl font-bold text-white mb-4"><?php echo htmlspecialchars($category['name']); ?></h2>
            <div class="flex overflow-x-auto space-x-4 scroll-container pb-4">
                <?php foreach ($animes as $anime): ?>
                <a href="anime_details.php?id=<?php echo $anime['id']; ?>" class="flex-shrink-0 w-36 md:w-48 group">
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
        </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php require_once 'common/bottom.php'; ?>