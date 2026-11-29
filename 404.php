<?php get_header(); ?>

<main class="error-wrapper">
    <!-- Box 1: board -->
    <div class="error-visual">
        <img src="https://9proxy.com/images/not-found/not-found.png" alt="UFO" class="spaceship">
        <div class="error-code-bg">404</div>
    </div>

    <!-- Box 2: Content -->
    <div class="error-content">
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-text">
            <?php pll_e('Xin lỗi, trang bạn đang tìm kiếm không tồn tại hoặc đã bị di chuyển. Hãy thử tìm kiếm hoặc quay lại trang chủ.') ?>
        </p>
    </div>

    <!-- Box 3: Search Form -->
    <form class="search-box-404" role="search" method="get" action="<?php echo home_url('/'); ?>">
        <i class="fa-solid fa-magnifying-glass" onclick="toggleMobileSearch()"></i>
        <input type="text" name="s" placeholder="<?php pll_e('Tìm kiếm'); ?>" value="<?php echo get_search_query(); ?>" />
    </form>

    <!-- Box 4: Navigation Buttons -->
    <?php
    // Lấy slug hoặc ID của ngôn ngữ hiện tại
    $current_lang = pll_current_language();

    // Lấy 4 category cha theo ngôn ngữ hiện tại
    $args = [
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'parent'     => 0,              // chỉ lấy category cha
        'number'     => 4,              // giới hạn 4 cái
        'lang'       => $current_lang,  // Polylang filter
    ];

    $footer_cates = get_terms($args);
    ?>

    <!-- Box 4: Navigation Buttons -->
    <div class="nav-buttons">
        <?php if (!empty($footer_cates) && !is_wp_error($footer_cates)) : ?>
            <?php foreach ($footer_cates as $cat) : ?>
                <a href="<?php echo get_term_link($cat); ?>" class="nav-button">
                    <?php echo esc_html($cat->name); ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Box 5: Home Button -->
    <a href="<?php echo esc_url(home_url('/')) ?>" class="home-button"><?php pll_e('Trở lại trang chủ') ?></a>
</main>

<?php get_footer(); ?>
