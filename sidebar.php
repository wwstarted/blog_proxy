<?php
$categories = proxy_get_category_tree();
$current_category = get_queried_object();
$current_term_id = is_category() ? $current_category->term_id : 0;

// Get parent category ID if current is child
$parent_term_id = 0;
if (is_category() && $current_category->parent != 0) {
    $parent_term_id = $current_category->parent;
}
?>

<!-- Sidebar Menu - 3 phần -->
<aside class="sidebar">
    <!-- Search Box -->
    <form class="sidebar-search" role="search" method="get" action="<?php echo home_url('/'); ?>" autocomplete="off">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input
            type="text"
            name="s"
            placeholder="<?php pll_e('Tìm kiếm'); ?>"
            value="<?php echo get_search_query(); ?>"
            autocomplete="off"
            autocorrect="off"
            autocapitalize="off"
            spellcheck="false" />
    </form>

    <nav class="sidebar-nav">
        <?php foreach ($categories as $category): ?>
            <?php
            $is_active = false;
            $is_parent_active = false;

            if (isset($category['term_id'])) {
                // Check if this is the current category
                $is_active = ($category['term_id'] == $current_term_id);

                // Check if this is the parent of current category
                $is_parent_active = ($category['term_id'] == $parent_term_id);

                // Check if any child is active
                if (isset($category['children'])) {
                    foreach ($category['children'] as $child) {
                        if (isset($child['term_id']) && $child['term_id'] == $current_term_id) {
                            $is_parent_active = true;
                            break;
                        }
                    }
                }
            } else {
                // "Tất cả" is active only on homepage
                $is_active = is_home() && !is_category();
            }
            ?>

            <?php if (isset($category['children'])): ?>
                <!-- Category with submenu -->
                <div class="sidebar-item-wrapper <?php echo ($is_parent_active || $is_active) ? 'open' : ''; ?>">
                    <a href="<?php echo $category['url']; ?>"
                        class="sidebar-item has-submenu <?php echo $is_active ? 'active' : ''; ?>">
                        <span><?php echo $category['name']; ?></span>
                        <i class="fa-solid fa-chevron-down submenu-icon" onclick="toggleSubmenu(event)"></i>
                    </a>
                    <div class="submenu">
                        <?php foreach ($category['children'] as $child): ?>
                            <?php
                            $is_child_active = isset($child['term_id']) && $child['term_id'] == $current_term_id;
                            ?>
                            <a href="<?php echo $child['url']; ?>"
                                class="submenu-item <?php echo $is_child_active ? 'active' : ''; ?>">
                                <?php echo $child['name']; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Simple category link -->
                <a href="<?php echo $category['url']; ?>"
                    class="sidebar-item <?php echo $is_active ? 'active' : ''; ?>">
                    <span><?php echo $category['name']; ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
</aside>