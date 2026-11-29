<?php get_header(); ?>

<main>
    <div class="container">
        <div class="main-content">
            <!-- Sidebar Menu -->
            <?php get_sidebar(); ?>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Breadcrumb -->
                <nav class="breadcrumb">
                    <a href="<?php echo home_url('/'); ?>"><?php pll_e('Trang chủ') ?></a>
                    <span class="separator">/</span>
                    <span class="current"><?php pll_e('Tìm kiếm:') ?> <?php echo get_search_query(); ?></span>
                </nav>

                <?php
                $search_heading_prefix = function_exists('pll__')
                    ? pll__('Tìm kiếm:')
                    : __('Search results for:', 'proxyflow_theme');
                ?>
                <h1 class="screen-reader-text">
                    <?php echo esc_html(trim($search_heading_prefix . ' ' . get_search_query())); ?>
                </h1>

                <!-- Search Results Section -->
                <section class="search-results-section">
                    <div class="search-results-list">
                        <?php
                        // 1. Lấy số trang hiện tại
                        $paged = proxy_get_paged();

                        // 2. Lấy tổng số trang từ main query
                        // WordPress đã tự động query search results
                        $total_pages = proxy_get_main_query_total_pages();

                        // 3. Redirect nếu page không hợp lệ
                        proxy_maybe_redirect_pagination($paged, $total_pages);

                        // 4. Hiển thị kết quả
                        if (have_posts()):
                            while (have_posts()):
                                the_post();

                                $categories = get_the_category();
                                $category_name = !empty($categories) ? $categories[0]->name : 'PROXY SERVERS';
                        ?>
                                <article class="search-result-item">
                                    <div class="search-result-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()): ?>
                                                <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium')); ?>"
                                                    alt="<?php the_title_attribute(); ?>" loading="lazy">
                                            <?php else: ?>
                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                                    alt="<?php the_title_attribute(); ?>" loading="lazy">
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="search-result-content">
                                        <h2 class="search-result-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                        <p class="search-result-excerpt">
                                            <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                                        </p>
                                        <div class="search-result-meta">
                                            <span class="search-result-date">
                                                <i class="fa-regular fa-calendar"></i>
                                                <?php echo get_the_date('d/m/Y'); ?>
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <div class="no-results">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <h2><?php pll_e('Không tìm thấy kết quả nào') ?></h2>
                                <p><?php pll_e('Không tìm thấy kết quả nào cho từ khóa') ?> "<strong><?php echo esc_html(get_search_query()); ?></strong>"</p>
                                <p><?php pll_e('Vui lòng thử lại với từ khóa khác.') ?></p>
                            </div>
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
