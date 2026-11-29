<?php get_header(); ?>

<main>
    <h1 class="screen-reader-text">
        <?php
        $site_name = wp_strip_all_tags(get_bloginfo('name'));
        $site_description = wp_strip_all_tags(get_bloginfo('description'));
        echo esc_html($site_description ? $site_name . ': ' . $site_description : $site_name);
        ?>
    </h1>
    <div class="container">
        <div class="main-content">
            <!-- Sidebar Menu - Dynamic từ WP Categories -->
            <?php get_sidebar(); ?>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Nổi bật nhất (5 bài mới nhất) -->
                <section class="featured-section">

                    <h2 class="section-title"><?php pll_e('Bài đăng mới nhất') ?></h2>

                    <div class="featured-content">
                        <?php
                        $current_lang = function_exists('pll_current_language') ? pll_current_language() : '';
                        // Use the same selector as pagination and the featured posts API.
                        $featured_posts = proxy_get_home_featured_posts(5);
                        $main_post = !empty($featured_posts) ? $featured_posts[0] : null;
                        $side_posts = array_slice($featured_posts, 1);

                        foreach ($featured_posts as $fp) {
                            echo '<!-- Featured ID: ' . $fp->ID . ' -->';
                        }

                        if ($main_post):
                            $main_categories = get_the_category($main_post->ID);
                            $main_category = !empty($main_categories) ? $main_categories[0] : null;
                            $main_category_name = $main_category ? $main_category->name : 'PROXY SERVERS';
                            $main_category_link = $main_category ? get_category_link($main_category->term_id) : '#';
                        ?>

                            <!-- Bài viết lớn bên trái -->
                            <article class="featured-main">
                                <div class="featured-main-image">
                                    <a href="<?php echo get_permalink($main_post->ID); ?>">
                                        <?php if (has_post_thumbnail($main_post->ID)): ?>
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url($main_post->ID, 'featured-large')); ?>"
                                                alt="<?php echo esc_attr(get_the_title($main_post->ID)); ?>">
                                        <?php else: ?>
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                                alt="<?php echo esc_attr(get_the_title($main_post->ID)); ?>">
                                        <?php endif; ?>
                                    </a>
                                </div>

                                <div class="featured-main-content">
                                    <div class="category-badge">
                                        <?php if ($main_category_link !== '#'): ?>
                                            <a href="<?php echo esc_url($main_category_link); ?>">
                                                <?php echo esc_html($main_category_name); ?>
                                            </a>
                                        <?php else: ?>
                                            <?php echo esc_html($main_category_name); ?>
                                        <?php endif; ?>
                                    </div>

                                    <h3 class="featured-title-heading">
                                        <a href="<?php echo get_permalink($main_post->ID); ?>" class="featured-main-title">
                                            <?php echo get_the_title($main_post->ID); ?>
                                        </a>
                                    </h3>

                                    <p class="featured-main-description">
                                        <?php echo wp_trim_words(get_the_excerpt($main_post->ID), 30); ?>
                                    </p>

                                    <div class="article-meta">
                                        <div class="date">
                                            <i class="fa-regular fa-calendar"></i>
                                            <span><?php echo get_the_date('d/m/Y', $main_post->ID); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </article>

                            <!-- Danh sách bài viết bên phải -->
                            <div class="featured-list">
                                <?php
                                foreach ($side_posts as $item):
                                    $item_categories = get_the_category($item->ID);
                                    $item_category = !empty($item_categories) ? $item_categories[0] : null;
                                    $item_category_name = $item_category ? $item_category->name : 'PROXY SERVERS';
                                    $item_category_link = $item_category ? get_category_link($item_category->term_id) : '#';
                                ?>

                                    <article class="featured-item">
                                        <a class="featured-item-image" href="<?php echo get_permalink($item->ID); ?>">
                                            <?php if (has_post_thumbnail($item->ID)): ?>
                                                <img src="<?php echo esc_url(get_the_post_thumbnail_url($item->ID, 'featured-small')); ?>"
                                                    alt="<?php echo esc_attr(get_the_title($item->ID)); ?>">
                                            <?php else: ?>
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                                    alt="<?php echo esc_attr(get_the_title($item->ID)); ?>">
                                            <?php endif; ?>
                                        </a>

                                        <div class="featured-item-content">
                                            <div class="category-badge">
                                                <?php if ($item_category_link !== '#'): ?>
                                                    <a href="<?php echo esc_url($item_category_link); ?>">
                                                        <?php echo esc_html($item_category_name); ?>
                                                    </a>
                                                <?php else: ?>
                                                    <?php echo esc_html($item_category_name); ?>
                                                <?php endif; ?>
                                            </div>

                                            <h3 class="featured-title-heading">
                                                <a href="<?php echo get_permalink($item->ID); ?>" class="featured-item-title">
                                                    <?php echo get_the_title($item->ID); ?>
                                                </a>
                                            </h3>

                                            <div class="article-meta">
                                                <div class="date">
                                                    <i class="fa-regular fa-calendar"></i>
                                                    <span><?php echo get_the_date('d/m/Y', $item->ID); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </article>

                                <?php endforeach; ?>
                            </div>

                        <?php endif; ?>
                    </div>
                </section>

                <!-- Bài đăng mới nhất (từ bài thứ 6 trở đi) -->
                <section class="latest-posts-section">

                    <h2 class="section-title"><?php pll_e('Nổi bật nhất') ?></h2>

                    <div class="latest-posts-grid" id="postsGrid">
                        <?php
                        // 1. Lấy số trang hiện tại
                        $paged = proxy_get_paged();

                        // 2. Cấu hình
                        $posts_per_page = 9;

                        // 3. Lấy IDs của 5 bài featured để exclude
                        $exclude_ids = array();
                        if (!empty($featured_posts)) {
                            foreach ($featured_posts as $fp) {
                                $exclude_ids[] = $fp->ID;
                            }
                        }

                        // 4. Query bài viết (exclude 5 bài đầu)
                        $args = array(
                            'post_type' => 'post',
                            'post_status' => 'publish',
                            'posts_per_page' => $posts_per_page,
                            'paged' => $paged,
                            'orderby' => 'date',
                            'order' => 'DESC',
                        );

                        if ($current_lang) {
                            $args['lang'] = $current_lang;
                        }

                        if (!empty($exclude_ids)) {
                            $args['post__not_in'] = $exclude_ids;
                        }

                        $posts_query = new WP_Query($args);

                        // 5. Tính total pages
                        $total_pages = max(1, $posts_query->max_num_pages);

                        // 6. Redirect nếu page không hợp lệ
                        proxy_maybe_redirect_pagination($paged, $total_pages);

                        // 7. Hiển thị posts
                        if ($posts_query->have_posts()):
                            while ($posts_query->have_posts()):
                                $posts_query->the_post();

                                $categories = get_the_category();
                                $primary_category = !empty($categories) ? $categories[0] : null;
                                $category_name = $primary_category ? $primary_category->name : 'PROXY SERVERS';
                                $category_link = $primary_category ? get_category_link($primary_category->term_id) : '#';
                        ?>
                                <article class="post-card">
                                    <a class="post-card-image" href="<?php the_permalink(); ?>">
                                        <?php if (has_post_thumbnail()): ?>
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'post-card')); ?>"
                                                alt="<?php the_title_attribute(); ?>" loading="lazy">
                                        <?php else: ?>
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                                alt="<?php the_title_attribute(); ?>" loading="lazy">
                                        <?php endif; ?>
                                    </a>
                                    <div class="post-card-content">
                                        <div class="category-badge">
                                            <?php if ($category_link !== '#'): ?>
                                                <a href="<?php echo esc_url($category_link); ?>">
                                                    <?php echo esc_html($category_name); ?>
                                                </a>
                                            <?php else: ?>
                                                <?php echo esc_html($category_name); ?>
                                            <?php endif; ?>
                                        </div>
                                        <h3 class="post-card-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h3>
                                        <div class="article-meta">
                                            <div class="date">
                                                <i class="fa-regular fa-calendar"></i>
                                                <span><?php echo get_the_date('M d, Y'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            <?php
                            endwhile;
                            wp_reset_postdata();
                        else:
                            ?>
                            <p class="no-posts"><?php pll_e('Không có bài viết nào.') ?></p>
                        <?php
                        endif;
                        ?>
                    </div>

                    <!-- Pagination -->
                    <?php proxy_render_pagination($paged, $total_pages); ?>
                </section>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
