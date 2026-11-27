<?php
/*
 Template Name: Privacy and security policy Page
 */
?>

<?php get_header(); ?>

<main>
    <div class="container">
        <div class="main-content">
            <!-- Sidebar Menu -->
            <?php get_sidebar(); ?>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Breadcrumb -->
                <?php if (function_exists("rank_math_the_breadcrumbs")) rank_math_the_breadcrumbs(); ?>
                <!-- Nội dung page -->
                <section class="page-content" style="color: #fff;">
                    <?php
                    while (have_posts()) : the_post();
                        the_content();
                    endwhile;
                    ?>
                </section>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>