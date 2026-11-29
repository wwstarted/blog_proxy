<?php get_header();

$cat_info = proxy_get_current_category_info();
$current_category = $cat_info['category'];
$parent_category = $cat_info['parent'];
?>

<main>
    <div class="container">
        <div class="main-content">
            <!-- Sidebar Menu -->
            <?php get_sidebar(); ?>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Breadcrumb -->
                <?php if (function_exists("rank_math_the_breadcrumbs")) rank_math_the_breadcrumbs(); ?>

                <?php if ($current_category instanceof WP_Term) : ?>
                    <h1 class="screen-reader-text"><?php echo esc_html($current_category->name); ?></h1>
                <?php endif; ?>

                <!-- Featured Section with Slider -->
                <section class="featured-section">
                    <h2 class="section-title"><?php pll_e('Nổi bật nhất'); ?></h2>

                    <div class="featured-slider-wrapper">
                        <div class="featured-slider" id="featuredSlider">
                            <?php
                            // Get featured posts with fallback
                            $featured_posts = proxy_get_featured_posts($current_category->slug, 4);

                            if (!empty($featured_posts)):
                                foreach ($featured_posts as $post):
                                    setup_postdata($post);
                                    $categories = get_the_category($post->ID);
                                    $category_name = !empty($categories) ? $categories[0]->name : 'PROXY SERVERS';
                            ?>

                                    <article class="featured-slide">
                                        <div class="featured-slide-image">
                                            <?php if (has_post_thumbnail($post->ID)): ?>
                                                <img src="<?php echo esc_url(get_the_post_thumbnail_url($post->ID, 'featured-large')); ?>"
                                                    alt="<?php echo esc_attr(get_the_title($post->ID)); ?>">
                                            <?php else: ?>
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                                    alt="<?php echo esc_attr(get_the_title($post->ID)); ?>">
                                            <?php endif; ?>
                                        </div>
                                        <div class="featured-slide-content">
                                            <div class="category-badge">
                                                <a href="<?php echo get_category_link($categories[0]->term_id); ?>">
                                                    <?php echo esc_html($category_name); ?>
                                                </a>
                                            </div>
                                            <h3 class="featured-title-heading">
                                                <a href="<?php echo get_permalink($post->ID); ?>" class="featured-slide-title">
                                                    <?php echo get_the_title($post->ID); ?>
                                                </a>
                                            </h3>
                                            <p class="featured-slide-description">
                                                <?php echo wp_trim_words(get_the_excerpt($post->ID), 30); ?>
                                            </p>
                                            <div class="article-meta">
                                                <div class="date">
                                                    <i class="fa-regular fa-calendar"></i>
                                                    <span><?php echo get_the_date('d/m/Y', $post->ID); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </article>

                            <?php
                                endforeach;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>

                        <!-- Slider Navigation -->
                        <button class="slider-nav slider-prev" aria-label="Previous slide">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button class="slider-nav slider-next" aria-label="Next slide">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>

                        <!-- Slider Dots -->
                        <div class="slider-dots" id="sliderDots"></div>
                    </div>
                </section>

                <!-- Bài đăng mới nhất -->
                <section class="latest-posts-section">
                    <h2 class="section-title"><?php pll_e('Bài đăng mới nhất'); ?></h2>

                    <div class="latest-posts-grid">
                        <?php
                        // 1. Lấy số trang hiện tại
                        $paged = proxy_get_paged();

                        // 2. Lấy tổng số trang từ main query
                        // WordPress đã tự động query category với posts_per_page = 9 (từ pre_get_posts)
                        $total_pages = proxy_get_main_query_total_pages();

                        // 3. Redirect nếu page không hợp lệ
                        proxy_maybe_redirect_pagination($paged, $total_pages);

                        // 4. Hiển thị posts từ main query
                        if (have_posts()):
                            while (have_posts()):
                                the_post();

                                $categories = get_the_category();
                                $category_name = !empty($categories) ? $categories[0]->name : 'PROXY SERVERS';
                        ?>
                                <article class="post-card">
                                    <div class="post-card-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()): ?>
                                                <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'post-card')); ?>"
                                                    alt="<?php the_title_attribute(); ?>" loading="lazy">
                                            <?php else: ?>
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                                    alt="<?php the_title_attribute(); ?>" loading="lazy">
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="post-card-content">
                                        <div class="category-badge">
                                            <a href="<?php echo get_category_link($categories[0]->term_id); ?>">
                                                <?php echo esc_html(esc_html($category_name)); ?>
                                            </a>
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
                        else:
                            ?>
                            <p class="no-posts">Không có bài viết nào trong danh mục này.</p>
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
