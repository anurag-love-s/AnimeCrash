</main>

<nav class="bottom-nav z-50">
    <div class="max-w-md mx-auto grid grid-cols-4 gap-4 text-center p-2">
        <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            $nav_items = [
                'index.php' => ['icon' => 'fa-home', 'label' => 'Home'],
                'schedule.php' => ['icon' => 'fa-calendar-alt', 'label' => 'Schedule'],
                'my_list.php' => ['icon' => 'fa-bookmark', 'label' => 'My List'],
                'profile.php' => ['icon' => 'fa-user', 'label' => 'Profile']
            ];
            
            foreach($nav_items as $page => $item) {
                $is_active = ($current_page == $page);
                $active_class = $is_active ? 'active' : '';
                echo "
                <a href='{$page}' class='nav-item {$active_class} text-gray-400 hover:text-red-600 transition-colors duration-200'>
                    <i class='fas {$item['icon']} fa-lg'></i>
                    <span class='block text-xs mt-1'>{$item['label']}</span>
                </a>
                ";
            }
        ?>
    </div>
</nav>

<!-- App-like UX JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Disable right-click context menu
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
        });

        // Disable text selection
        document.body.style.userSelect = 'none';
        
        // Optional: Disable pinch-to-zoom - use with caution for accessibility
        // document.addEventListener('touchmove', function (e) {
        //     if (e.touches.length > 1) {
        //         e.preventDefault();
        //     }
        // }, { passive: false });
    });
</script>

</body>
</html>