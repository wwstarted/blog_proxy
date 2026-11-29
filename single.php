<?php
get_header();

// Track post views
if (is_single()) {
    proxy_set_post_views(get_the_ID());
}

// Get current post categories
$categories = get_the_category();
$current_category = !empty($categories) ? $categories[0] : null;
$parent_category = null;

if ($current_category && $current_category->parent != 0) {
    $parent_category = get_category($current_category->parent);
}
?>

<main>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <!-- Post content -->
            <div class="container-single">
                <!-- Main Content -->
                <div class="main-content-single">
                    <!-- Breadcrumb -->
                    <?php if (function_exists("rank_math_the_breadcrumbs")) rank_math_the_breadcrumbs(); ?>

                    <!-- Content Box -->
                    <article class="content-box">
<!--                         <a href="<?php echo $current_category ? esc_url(get_category_link($current_category->term_id)) : home_url('/'); ?>" class="category-label"> -->
                            <?php echo $current_category ? esc_html($current_category->name) : 'Proxy'; ?>
                        </a>

                        <h1 class="post-title"><?php the_title(); ?></h1>

                        <div class="post-date">
                            <i class="fa-regular fa-calendar"></i>
                            <span><?php echo get_the_date('M d, Y'); ?></span>
                            <span class="post-author-inline">
                                - <?php pll_e('Tác giả'); ?>:
                                <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                                    <?php echo get_the_author_meta('display_name'); ?>
                                </a>
                            </span>
                        </div>

                        <div class="post-content">
                            <?php
                            $post_description = get_post_meta(get_the_ID(), 'post_description', true);
                            if (!empty($post_description)):
                            ?>
                                <div class="post-description">
                                    <?php echo wp_kses_post(wpautop($post_description)); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (has_post_thumbnail()): ?>
                                <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>"
                                    alt="<?php the_title_attribute(); ?>"
                                    class="featured-image">
                            <?php endif; ?>

                            <!-- Đặt Mobile TOC ở đây - SAU ảnh, TRƯỚC nội dung chính -->
                            <div class="mobile-toc-wrapper">
                                <div class="mobile-toc-title">
                                    <?php pll_e('Mục lục'); ?>
                                    <button class="toc-toggle" aria-label="Toggle Table of Contents">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>
                                </div>
                                <div class="mobile-toc-container">
                                    <div id="mobile-toc-list"></div>
                                </div>
                            </div>

                            <!-- Nội dung bài viết - KHÔNG dùng the_content() ở đây nữa -->
                            <?php
                            // Thay vì the_content();
                            // Dùng cách này để tránh filter làm hỏng vị trí TOC
                            $content = get_the_content();
                            $content = apply_filters('the_content', $content);
                            $content = str_replace(']]>', ']]&gt;', $content);
                            echo $content;
                            ?>
                        </div>

                        <!-- Author Box -->
                        <div class="author-box-section">
                            <h3 class="author-box-title">About the author</h3>
                            <div class="author-box">
                                <?php
                                $author_id = get_the_author_meta('ID');
                                $author_avatar = proxy_get_user_avatar_url($author_id, 160);
                                $author_position = get_the_author_meta('author_position');
                                ?>
                                <img src="<?php echo esc_url($author_avatar); ?>"
                                    alt="<?php echo esc_attr(get_the_author_meta('display_name')); ?>"
                                    class="author-avatar">

                                <div class="author-info">
                                    <div class="author-header">
                                        <div class="author-name-group">
                                            <div class="author-name"><?php echo get_the_author_meta('display_name'); ?></div>
                                            <div class="author-position">
                                                <?php echo $author_position ? esc_html($author_position) : 'Author'; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="author-bio">
                                        <?php
                                        $author_bio = get_the_author_meta('description');
                                        echo $author_bio ? $author_bio : 'Chưa có tiểu sử cho tác giả này.';
                                        ?>
                                    </p>

                                    <?php if ($author_id): ?>
                                        <?php
                                        // Lấy slug trang Authors Page theo ngôn ngữ hiện tại
                                        $author_page_slug = 'author'; // default (English)
                                        $author_nicename = get_userdata($author_id)->user_nicename;
                                        $lang_prefix = '';

                                        if (function_exists('pll_current_language') && function_exists('pll_default_language')) {
                                            $current_lang = pll_current_language();
                                            $default_lang = pll_default_language();

                                            // Chỉ thêm prefix nếu không phải ngôn ngữ mặc định
                                            if ($current_lang && $current_lang !== $default_lang) {
                                                $lang_prefix = '/' . $current_lang;
                                            }

                                            // Tìm trang có template "Authors Page" trong ngôn ngữ hiện tại
                                            $authors_pages = get_pages(array(
                                                'meta_key'   => '_wp_page_template',
                                                'meta_value' => 'authors.php',
                                                'lang'       => $current_lang, // Polylang filter
                                            ));

                                            if (!empty($authors_pages)) {
                                                $author_page_slug = $authors_pages[0]->post_name; // "author", "tac-gia", "zuozhe"
                                            }
                                        }

                                        $author_detail_url = home_url($lang_prefix . '/' . $author_page_slug . '/' . $author_nicename . '/');
                                        ?>
                                        <a href="<?php echo esc_url($author_detail_url); ?>" class="author-learn-more">
                                            <?php echo pll__('Learn more about') ?>
                                            <?php echo get_the_author_meta('display_name'); ?> →
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Share Section -->
                        <div class="share-section">
                            <h3 class="share-title">Share with:</h3>
                            <div class="share-buttons">
                                <a href="#" class="share-btn share-facebook" title="Chia sẻ lên Facebook">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                    </svg>
                                </a>
                                <a href="#" class="share-btn share-twitter" title="Chia sẻ lên Twitter">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                    </svg>
                                </a>
                                <a href="#" class="share-btn share-telegram" title="Chia sẻ lên Telegram">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                <aside class="sidebar-single desktop-toc">
                    <div class="sidebar-wrapper">
                        <h2 class="sidebar-title"><?php pll_e('Mục lục'); ?></h2>
                        <div class="toc-container">
                            <!-- TOC sẽ được JS chèn vào đây -->
                            <div id="desktop-toc-list"></div>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Related Posts -->
            <section class="related-posts-section">
                <div class="related-container">
                    <h2 class="section-title"><?php pll_e('Có thể bạn quan tâm'); ?></h2>
                    <div class="related-grid" id="relatedPosts">
                        <?php
                        if ($current_category):
                            $related_args = array(
                                'posts_per_page' => 6,
                                'post__not_in' => array(get_the_ID()),
                                'category__in' => array($current_category->term_id),
                                'post_status' => 'publish',
                                'orderby' => 'rand'
                            );

                            $related_query = new WP_Query($related_args);

                            if ($related_query->have_posts()):
                                while ($related_query->have_posts()):
                                    $related_query->the_post();
                                    $rel_categories = get_the_category();
                                    $rel_category_name = !empty($rel_categories) ? $rel_categories[0]->name : 'Proxy';
                        ?>
                                    <div class="related-post-card" onclick="window.location.href='<?php the_permalink(); ?>'">
                                        <?php if (has_post_thumbnail()): ?>
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'post-card')); ?>"
                                                alt="<?php the_title_attribute(); ?>"
                                                class="related-post-image">
                                        <?php else: ?>
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                                alt="<?php the_title_attribute(); ?>"
                                                class="related-post-image">
                                        <?php endif; ?>
                                        <div class="related-post-content">
                                            <div class="related-post-category"><?php echo esc_html($rel_category_name); ?></div>
                                            <h3 class="related-post-title"><?php the_title(); ?></h3>
                                            <div class="related-post-date"><?php echo get_the_date('d \T\h\á\n\g m, Y'); ?></div>
                                        </div>
                                    </div>
                        <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                        endif;
                        ?>
                    </div>
                    <?php if ($current_category): ?>
                        <div class="view-all-related">
                            <a href="<?php echo esc_url(get_category_link($current_category->term_id)); ?>" class="btn-view-all">
                                <?php pll_e('Xem tất cả'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

    <?php endwhile;
    endif; ?>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tables = document.querySelectorAll(".post-content table");

        tables.forEach(table => {
            // Bỏ qua nếu table đã được wrap
            if (table.parentElement.classList.contains("table-scroll")) return;

            // Tạo wrapper
            const wrapper = document.createElement("div");
            wrapper.className = "table-scroll";

            // Wrap table
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);

            const maxWidth = 250; // Max width cho cell

            // Set nowrap cho tất cả cells trước
            const allCells = table.querySelectorAll("th, td");
            allCells.forEach(cell => {
                cell.style.whiteSpace = "nowrap";
            });

            // Đợi browser render để tính width
            setTimeout(() => {
                const rows = table.querySelectorAll("tr");
                if (rows.length === 0) return;

                // Tính width tự nhiên của từng cột
                const firstRow = rows[0];
                const columnCount = firstRow.querySelectorAll("th, td").length;
                const columnWidths = new Array(columnCount).fill(0);

                rows.forEach(row => {
                    const cells = row.querySelectorAll("th, td");
                    cells.forEach((cell, colIndex) => {
                        const naturalWidth = cell.offsetWidth;
                        columnWidths[colIndex] = Math.max(columnWidths[colIndex], naturalWidth);
                    });
                });

                // TRƯỜNG HỢP ĐẶC BIỆT: Table 2 cột - chia đều 50/50
                if (columnCount === 2) {
                    // Thêm class để CSS có thể target riêng
                    table.classList.add('table-2-columns');

                    // Set table width = 100% với !important để override CSS
                    table.style.setProperty('width', '100%', 'important');
                    table.style.setProperty('min-width', '100%', 'important');
                    table.style.setProperty('table-layout', 'fixed', 'important');

                    // Tắt scroll vì table 2 cột đủ nhỏ để fit trong container
                    wrapper.style.overflowX = "hidden";

                    rows.forEach(row => {
                        const cells = row.querySelectorAll("th, td");
                        cells.forEach((cell) => {
                            cell.style.width = "50%";
                            cell.style.whiteSpace = "normal";
                            cell.style.wordWrap = "break-word";
                            cell.style.overflowWrap = "break-word";
                        });
                    });
                    return; // Kết thúc xử lý cho table 2 cột
                }

                // Áp dụng width cho từng cột (table 3+ cột)
                rows.forEach(row => {
                    const cells = row.querySelectorAll("th, td");
                    cells.forEach((cell, colIndex) => {
                        const columnWidth = columnWidths[colIndex];

                        if (columnWidth > maxWidth) {
                            // Cột này có content dài: force wrap
                            cell.style.width = maxWidth + "px";
                            cell.style.maxWidth = maxWidth + "px";
                            cell.style.whiteSpace = "normal";
                            cell.style.wordWrap = "break-word";
                            cell.style.overflowWrap = "break-word";
                        } else {
                            // Cột này có content ngắn: giữ nowrap, không set width
                            cell.style.whiteSpace = "nowrap";
                            // KHÔNG set width - để table tự tính
                        }
                    });
                });
            }, 50);
        });
    });
</script>

<?php get_footer(); ?>
