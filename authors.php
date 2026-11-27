<?php
/*
 Template Name: Authors Page
 */
?>

<?php get_header(); ?>

<main>
    <div class="container">
        <!-- Breadcrumb -->
        <?php if (function_exists("rank_math_the_breadcrumbs")) rank_math_the_breadcrumbs(); ?>

        <h1 class="authors-page-title"><?php echo pll_e('Meet our authors') ?></h1>

        <div class="authors-list">
            <?php
            // Get all users who have published posts
            $args = array(
                'who' => 'authors',
                'has_published_posts' => true,
                'orderby' => 'post_count',
                'order' => 'DESC'
            );

            $authors = get_users($args);

            if ($authors) :
                foreach ($authors as $author) :
                    $author_id = $author->ID;
                    $author_name = get_the_author_meta('display_name', $author_id);
                    $author_position = get_the_author_meta('author_position', $author_id);
                    $author_bio = get_the_author_meta('description', $author_id);
                    $author_avatar = get_avatar_url($author_id, array('size' => 200));
                    $post_count = count_user_posts($author_id, 'post');

                    // Skip if no posts
                    if ($post_count == 0) continue;

                    // Build author URL đúng theo ngôn ngữ hiện tại
                    $author_slug = $author->user_nicename;
                    $author_base_slugs = array('en' => 'author', 'vi' => 'tac-gia', 'zh' => 'zuozhe');
                    $current_lang  = function_exists('pll_current_language') ? pll_current_language() : 'en';
                    $default_lang  = function_exists('pll_default_language') ? pll_default_language() : 'en';
                    $author_base   = isset($author_base_slugs[$current_lang]) ? $author_base_slugs[$current_lang] : 'author';

                    if ($current_lang === $default_lang) {
                        $author_posts_url = home_url('/' . $author_base . '/' . $author_slug . '/');
                    } else {
                        $author_posts_url = home_url('/' . $current_lang . '/' . $author_base . '/' . $author_slug . '/');
                    }
            ?>
                    <div class="author-card-horizontal">
                        <div class="author-card-left">
                            <img src="<?php echo esc_url($author_avatar); ?>"
                                alt="<?php echo esc_attr($author_name); ?>"
                                class="author-card-avatar">
                            <div class="author-card-info">
                                <h2 class="author-card-name"><?php echo esc_html($author_name); ?></h2>
                                <p class="author-card-position">
                                    <?php echo $author_position ? esc_html($author_position) : 'Author'; ?>
                                </p>
                            </div>
                        </div>

                        <div class="author-card-center">
                            <p class="author-card-bio">
                                <?php
                                if ($author_bio) {
                                    echo esc_html($author_bio);
                                } else {
                                    echo 'No bio available for this author.';
                                }
                                ?>
                            </p>
                        </div>

                        <div class="author-card-right">
                            <a href="<?php echo esc_url($author_posts_url); ?>" class="author-card-btn">
                                <?php echo pll_e('Learn more') ?>
                            </a>
                        </div>
                    </div>
                <?php
                endforeach;
            else :
                ?>
                <p class="no-authors">No authors found.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>