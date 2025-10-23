<?php
$page_title = 'Release Schedule';
require_once 'common/header.php';

// This is a placeholder page. A real schedule would require a dedicated API endpoint.
// For demonstration, we'll display a static message.
?>

<div class="max-w-4xl mx-auto text-center py-16">
    <i class="fas fa-calendar-alt text-6xl text-red-500"></i>
    <h1 class="mt-6 text-3xl font-bold">Release Schedule</h1>
    <p class="text-gray-400 mt-4 max-w-lg mx-auto">
        The release schedule feature is currently under development. In a future version, this page will display a weekly calendar of upcoming episode releases, powered by a dedicated scheduling API.
    </p>
    <a href="index.php" class="mt-8 inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-md">
        <i class="fas fa-home mr-2"></i> Go to Homepage
    </a>
</div>

<?php require_once 'common/bottom.php'; ?>