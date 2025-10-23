<?php
require_once 'common/config.php';

if (!isset($_GET['ep_id'])) {
    header("Location: index.php");
    exit();
}

$episode_id = $_GET['ep_id'];

// Fetch streaming data (sources and subtitles) from API
$api_url = CONSUMET_API_URL . "/anime/gogoanime/watch/" . urlencode($episode_id);
$api_response = @file_get_contents($api_url);
$stream_data = $api_response ? json_decode($api_response, true) : null;
$stream_url = '';
$subtitles = [];

// Find the .m3u8 source (HLS is best for multiple tracks)
if (isset($stream_data['sources'])) {
    foreach ($stream_data['sources'] as $source) {
        if (strpos($source['url'], '.m3u8') !== false) {
            $stream_url = $source['url'];
            break; // Prioritize HLS stream
        }
    }
    // Fallback to 'default' or first available source if no HLS found
    if (empty($stream_url) && !empty($stream_data['sources'])) {
        foreach ($stream_data['sources'] as $source) {
            if ($source['quality'] === 'default' || $source['quality'] === 'backup') {
                 $stream_url = $source['url'];
                 break;
            }
        }
        if (empty($stream_url)) {
            $stream_url = $stream_data['sources'][0]['url'];
        }
    }
}

// Get the subtitles array
if (isset($stream_data['subtitles'])) {
    $subtitles = $stream_data['subtitles'];
}


// Fetch anime info for "Up Next" list
$anime_title = "Episode";
$episodes = [];
$current_episode_number = null;

// Determine if it's from local DB or live API
$anime_id_from_db = $_GET['anime_id'] ?? null;
$api_id_from_live = $_GET['api_id'] ?? null;
$base_anime_id = null;

if ($anime_id_from_db) {
    $stmt = $pdo->prepare("SELECT id, title, episode_api_id FROM animes WHERE id = ?");
    $stmt->execute([$anime_id_from_db]);
    $anime = $stmt->fetch();
    if ($anime) {
        $base_anime_id = $anime['episode_api_id'];
        $anime_title = $anime['title'];
    }
} elseif ($api_id_from_live) {
    $base_anime_id = $api_id_from_live;
}

if ($base_anime_id) {
    $info_api_url = CONSUMET_API_URL . "/anime/gogoanime/info/" . urlencode($base_anime_id);
    $info_response = @file_get_contents($info_api_url);
    $info_data = $info_response ? json_decode($info_response, true) : null;
    if ($info_data) {
        $episodes = $info_data['episodes'] ?? [];
        if(empty($anime_title) || $anime_title === "Episode") $anime_title = $info_data['title'];
        // Find current episode number
        foreach($episodes as $ep) {
            if ($ep['id'] == $episode_id) {
                $current_episode_number = $ep['number'];
                break;
            }
        }
    }
}

$page_title = $anime_title . ($current_episode_number ? " - Episode " . $current_episode_number : "");
require_once 'common/header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="aspect-video bg-black rounded-lg overflow-hidden relative">
        <?php if ($stream_url): ?>
            <video id="player" playsinline controls>
                <source src="<?php echo htmlspecialchars($stream_url); ?>" type="application/x-mpegURL">
                
                <!-- Subtitles will be injected here by PHP -->
                <?php if (!empty($subtitles)): ?>
                    <?php foreach ($subtitles as $index => $sub): ?>
                        <track
                            kind="captions"
                            label="<?php echo htmlspecialchars($sub['lang']); ?>"
                            srclang="<?php echo substr($sub['lang'], 0, 2); // e.g., 'en' from 'English' ?>"
                            src="<?php echo htmlspecialchars($sub['url']); ?>"
                            <?php if ($sub['lang'] === 'English') echo 'default'; // Make English default if available ?>
                        >
                    <?php endforeach; ?>
                <?php endif; ?>
            </video>
        <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                    <h2 class="text-xl font-bold">Failed to load video stream.</h2>
                    <p class="text-gray-400">The source may be unavailable. Please try again later.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-4 p-4 bg-gray-900/50 rounded-lg">
        <h1 class="text-2xl font-bold"><?php echo htmlspecialchars($anime_title); ?></h1>
        <?php if ($current_episode_number): ?>
        <h2 class="text-lg text-red-500">Watching Episode <?php echo $current_episode_number; ?></h2>
        <?php endif; ?>
    </div>

    <!-- Up Next Episode List -->
    <?php if (!empty($episodes)): ?>
    <div class="mt-6">
        <h3 class="text-xl font-bold mb-3">Up Next</h3>
        <div class="bg-gray-900/50 rounded-lg max-h-64 overflow-y-auto">
        <?php
            $next_ep_found = false;
            foreach ($episodes as $ep) {
                $is_current = ($ep['id'] == $episode_id);
                $ep_link = $anime_id_from_db 
                    ? "watch.php?ep_id=".urlencode($ep['id'])."&anime_id=".$anime_id_from_db 
                    : "watch.php?ep_id=".urlencode($ep['id'])."&api_id=".urlencode($api_id_from_live);
                
                if ($next_ep_found) {
                    echo "<a href='{$ep_link}' class='block p-4 border-b border-gray-800 hover:bg-gray-800/70 transition-colors'>";
                    echo "<span class='text-red-500 font-semibold'>Episode ".htmlspecialchars($ep['number'])."</span>";
                    echo "</a>";
                }
                if ($is_current) {
                    $next_ep_found = true;
                }
            }
            if(!$next_ep_found || !isset(end($episodes)['id']) || end($episodes)['id'] == $episode_id){
                 echo "<p class='p-4 text-gray-400'>You are watching the last available episode.</p>";
            }
        ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const player = new Plyr('#player', {
      captions: { active: true, update: true, language: 'en' },
  });
  window.player = player;
});
</script>

<?php require_once 'common/bottom.php'; ?>