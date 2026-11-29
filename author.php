<?php

get_header();

// Get author info
$author_id = get_query_var('author');
$author = get_userdata($author_id);

if (!$author) {
    wp_redirect(home_url('/404'));
    exit;
}

$author_name = $author->display_name;
$author_position = get_the_author_meta('author_position', $author_id);
$author_bio = get_the_author_meta('description', $author_id);
$author_avatar = get_avatar_url($author_id, array('size' => 400));
$author_linkedin = get_the_author_meta('linkedin', $author_id);
?>

<main class="author-page">
    <div class="author-page-container">
        <!-- Author Header Section -->
        <div class="author-header">
            <div class="author-header-title-wrapper">
                <h1 class="author-header-title">
                    <?php echo pll_e('Hello, I\'m') ?> <?php echo esc_html($author_name); ?>
                </h1>
                <p class="author-header-position">
                    <?php echo $author_position ? esc_html($author_position) : 'Author'; ?>
                </p>
            </div>

            <div class="author-header-content">
                <div class="author-header-left">
                    <?php if ($author_bio): ?>
                        <?php echo wpautop(esc_html($author_bio)); ?>
                    <?php else: ?>
                        <p>No bio available for this author.</p>
                    <?php endif; ?>

                    <?php if ($author_linkedin): ?>
                        <a href="<?php echo esc_url($author_linkedin); ?>"
                            class="author-linkedin-btn"
                            target="_blank"
                            rel="noopener noreferrer">
                            <i class="fa-brands fa-linkedin-in"></i>
                            Connect on LinkedIn
                        </a>
                    <?php endif; ?>
                </div>

                <div class="author-header-right">
                    <img src="<?php echo esc_url($author_avatar); ?>"
                        alt="<?php echo esc_attr($author_name); ?>"
                        class="author-header-avatar">
                </div>
            </div>
        </div>

        <!-- Author Posts Section -->
        <h2 class="author-posts-title">
            <?php pll_e("Một số bài viết mới của tôi"); ?>
        </h2>
        <div class="author-posts-section">
            <?php
            // Lấy số trang hiện tại
            $paged = proxy_get_paged();

            $posts_args = array(
                'author' => $author_id,
                'posts_per_page' => 5,  // 5 posts mỗi trang
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC',
                'paged' => $paged
            );

            $author_posts = new WP_Query($posts_args);

            // Tính total pages
            $total_pages = max(1, $author_posts->max_num_pages);

            // Redirect nếu page không hợp lệ
            proxy_maybe_redirect_pagination($paged, $total_pages);

            if ($author_posts->have_posts()) :
            ?>
                <div class="author-posts-list">
                    <?php while ($author_posts->have_posts()) : $author_posts->the_post(); ?>
                        <article class="author-post-item">
                            <a href="<?php the_permalink(); ?>" class="author-post-link">
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="author-post-thumbnail">
                                        <img src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium')); ?>"
                                            alt="<?php the_title_attribute(); ?>">
                                    </div>
                                <?php else: ?>
                                    <div class="author-post-thumbnail author-post-thumbnail-placeholder">
                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/placeholder.jpg'); ?>"
                                            alt="<?php the_title_attribute(); ?>">
                                    </div>
                                <?php endif; ?>

                                <div class="author-post-content">
                                    <?php
                                    $categories = get_the_category();
                                    if (!empty($categories)):
                                    ?>
                                        <span class="author-post-category">
                                            <?php echo esc_html($categories[0]->name); ?>
                                        </span>
                                    <?php endif; ?>

                                    <h3 class="author-post-title"><?php the_title(); ?></h3>

                                    <div class="author-post-meta">
                                        <time datetime="<?php echo get_the_date('c'); ?>">
                                            <?php echo get_the_date('M d, Y'); ?>
                                        </time>
                                    </div>
                                </div>
                            </a>
                        </article>
                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <?php proxy_render_pagination($paged, $total_pages, 2, 'author'); ?>

            <?php else: ?>
                <p class="no-posts"><?php pll_e('This author hasn\'t published any posts yet.'); ?></p>
            <?php endif;
            wp_reset_postdata();
            ?>
        </div>
        <?php
        ?>
    </div>
</main>

<?php get_footer(); ?>
