<?php
function mytheme_setup()
{
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'mytheme_setup');

// Ẩn header setting default của WP
// add_filter('show_admin_bar', '__return_false');

// tạo đường dẫn đến css js và các dẫn link khác
function nineproxy_theme_enqueue_assets()
{
    // Gọi file CSS chính của theme
    wp_enqueue_style('main-style', get_stylesheet_directory_uri() . '/style.css', array(), filemtime(get_stylesheet_directory() . '/style.css'));

    // Gọi Link CDN Font awesome
    wp_enqueue_style('font-icon', '//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css', array(), '1.0', 'all');


    // Gọi thêm các file CSS con trong thư mục /css/
    wp_enqueue_style('nineproxy-home', get_template_directory_uri() . '/css/home.css', array(), filemtime(get_stylesheet_directory() . '/css/home.css'));
    wp_enqueue_style('nineproxy-cate', get_template_directory_uri() . '/css/cate.css', array(), filemtime(get_stylesheet_directory() . '/css/cate.css'));
    wp_enqueue_style('nineproxy-search', get_template_directory_uri() . '/css/search.css', array(), filemtime(get_stylesheet_directory() . '/css/search.css'));
    wp_enqueue_style('nineproxy-ablout', get_template_directory_uri() . '/css/about.css', array(), filemtime(get_stylesheet_directory() . '/css/about.css'));
    wp_enqueue_style('nineproxy-authors', get_template_directory_uri() . '/css/authors.css', array(), filemtime(get_stylesheet_directory() . '/css/authors.css'));
    wp_enqueue_style('nineproxy-author', get_template_directory_uri() . '/css/author.css', array(), filemtime(get_stylesheet_directory() . '/css/author.css'));

    // Thêm CSS cho single post page
    if (is_single()) {
        wp_enqueue_style('nineproxy-single', get_template_directory_uri() . '/css/single.css', array(), filemtime(get_stylesheet_directory() . '/css/single.css'));
    }
    // Gọi file JS trong thư mục /js/
    wp_enqueue_script('nineproxy-header', get_template_directory_uri() . '/js/header.js', array('jquery'), filemtime(get_template_directory() . '/js/header.js'), true);
    wp_enqueue_script('nineproxy-home', get_template_directory_uri() . '/js/home.js', array('jquery'), filemtime(get_template_directory() . '/js/home.js'), true);
    wp_enqueue_script('nineproxy-cate', get_template_directory_uri() . '/js/cate.js', array('jquery'), filemtime(get_template_directory() . '/js/cate.js'), true);
    wp_enqueue_script('nineproxy-pagination', get_template_directory_uri() . '/js/pagination.js', array('jquery'), filemtime(get_template_directory() . '/js/pagination.js'), true);
    // Thêm JS cho single post page
    if (is_single()) {
        wp_enqueue_script('nineproxy-single', get_template_directory_uri() . '/js/single.js', array('jquery'), filemtime(get_template_directory() . '/js/single.js'), true);
    }
    // Localize script for AJAX in home.js
    wp_localize_script('nineproxy-home', 'proxyAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('proxy_nonce')
    ));
}

add_action('wp_enqueue_scripts', 'nineproxy_theme_enqueue_assets');

// Quy định page 404 
function theme_custom_404_style()
{
    if (is_404()) {
        wp_enqueue_style('custom-404', get_template_directory_uri() . '/css/404.css', array(), filemtime(get_stylesheet_directory() . '/css/about.css'));
    }
}
add_action('wp_enqueue_scripts', 'theme_custom_404_style');


// Đăng ký setup languages cho menu header
function mytheme_register_menus()
{
    register_nav_menus(array(
        'primary_menu' => __('Primary Menu', 'textdomain'),
    ));
}
add_action('init', 'mytheme_register_menus');

// Đăng ký setup languages cho menu footer
function register_footer_menus()
{
    register_nav_menus(array(
        'footer_company'   => 'Footer - Công Ty',
        'footer_product'   => 'Footer - Sản Phẩm',
        'footer_policy'    => 'Footer - Chính Sách',
        'footer_tool'  => 'Footer - Công Cụ Miễn Phí',
    ));
}
add_action('init', 'register_footer_menus');

// Load newsletter template
function get_newsletter()
{
    get_template_part('template-parts/newsletter');
}

// Load community template
function get_community()
{
    get_template_part('template-parts/community');
}

// Add featured post metabox
function add_featured_post_metabox()
{
    add_meta_box(
        'featured_post_metabox',
        'Nổi bật',
        'featured_post_metabox_callback',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'add_featured_post_metabox');

function featured_post_metabox_callback($post)
{
    wp_nonce_field('featured_post_nonce', 'featured_post_nonce');
    $value = get_post_meta($post->ID, 'featured_post', true);
?>
    <label style="display: block; padding: 10px 0;">
        <input type="checkbox" name="featured_post" value="1" <?php checked($value, '1'); ?>>
        <strong>Đánh dấu là bài viết nổi bật</strong>
        <p style="color: #666; font-size: 12px; margin: 5px 0 0 0;">
            Bài viết nổi bật sẽ hiển thị trong slider
        </p>
    </label>
<?php
}

function save_featured_post_metabox($post_id)
{
    if (!isset($_POST['featured_post_nonce'])) return;
    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['featured_post_nonce'])), 'featured_post_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (wp_is_post_revision($post_id)) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['featured_post'])) {
        update_post_meta($post_id, 'featured_post', '1');
    } else {
        delete_post_meta($post_id, 'featured_post');
    }
}
add_action('save_post', 'save_featured_post_metabox');

// Theme Support
function proxy_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    // Set thumbnail sizes
    set_post_thumbnail_size(800, 600, true);
    add_image_size('featured-large', 800, 450, true);
    add_image_size('featured-small', 350, 250, true);
    add_image_size('post-card', 600, 400, true);
}
add_action('after_setup_theme', 'proxy_theme_setup');


add_action('init', 'proxy_register_polylang_strings');
function proxy_register_polylang_strings()
{
    if (!function_exists('pll_register_string')) {
        return;
    }

    $group = 'theme-ui';

    $strings = array(
        // Header - Menu chính
        'Tin tức',
        'Sản phẩm',
        'Bản giá',
        'Tài liệu & Hỗ trợ',
        'Tài liệu & hỗ trợ',
        'Giải pháp',
        'Tải xuống',
        'Liên hệ',
        'Đối tác',

        // Header - Sản phẩm
        'PROXY DÂN CƯ',
        'Proxy dân cư - IP',
        'Proxy dân cư - GB',
        'Datacenter Proxies',
        'CÁC CÔNG CỤ MIỄN PHÍ',
        'Kiểm tra nhận diện trình duyệt',
        'Web Proxy',
        'Web proxy',
        'Sắp ra mắt',
        'Ưu đãi 81%',
        'Ưu đãi 78%',
        'Ưu đãi 30%',
        'Phủ sóng 90+ khu vực với hơn 20 triệu IP dân cư thật - hỗ trợ định vị chính xác và kết nối ổn định toàn cầu.',
        'Mở rộng thu thập dữ liệu, duy trì tách biệt danh tính bằng mạng lưới đáng tin cậy.',
        'Kiểm tra dấu vân tay kỹ thuật số của bạn bằng công cụ kiểm tra từ 9Proxy - hiểu rõ cách trình duyệt của bạn được nhận diện, bảo vệ quyền riêng tư và tránh bị theo dõi trực tuyến.',
        'Truy cập bảo mật, ổn định và không giới hạn – nền tảng proxy giúp bạn tự do kết nối thế giới theo cách của riêng mình.',
        'Truy cập không giới hạn hơn 50.000+ proxy data center cao cấp với phiên hoạt động ổn định, duy trì lâu dài.',

        // Header - Bảng giá
        'THANH TOÁN THEO IP',
        'THANH TOÁN THEO GB',
        'GÓI COMBO',
        'BẮT ĐẦU TỪ',
        'Giảm 81% + Tặng 500 IP',
        'Giảm 78% + Tặng 5GB',
        'Dễ dàng so sánh giá - săn ưu đãi tốt nhất chỉ trong vài bước',
        'Tổng hợp giá',
        'Gói IP+GB',
        'Gói IP + BG',
        'Giải pháp proxy linh hoạt phù hợp theo từng nhu cầu sử dụng. Bạn có thể chọn nhiều gói dung lượng khác nhau với mức giá cạnh tranh và hiệu suất ổn định.',

        // Header - Tài liệu
        'HƯỚNG DẪN SỬ DỤNG NHANH',
        'Bắt đầu',
        'Hướng dẫn người dùng',
        'Tài liệu API',
        'Tích hợp',
        'Quản lý thanh toán',
        'Xử lý sự cố',
        'TÀI LIỆU & HỖ TRỢ',
        'Lịch sử cập nhập',
        'Câu hỏi thường gặp',

        // Header - Giải pháp
        'SERP & SEO',
        'Digital Marketing',
        'Ad Tech',
        'AD Tech',
        'Nghiên cứu thị trường',
        'Tự động thu thập dữ liệu',
        'Phân tích & thu thập dữ liệu từ web tối ưu',
        'Tối ưu hiệu sức SEO để nâng thứ hạng tìm kiếm',
        'Tối ưu hóa việc quản lý hồ sơ Digital Marketing',
        'Tối ưu hiệu quả chiến dịch với công nghệ hiện đại',
        'Đưa ra dữ liệu phân tích chuyên sâu, nên tảng cho quyết định kinh doanh sáng suốt',

        // Header - Tải xuống
        'CHO WINDOWS',
        'CHO MACOS',
        'CHO LINUX',
        'Tải xuống cho Windows',
        'Tải xuống cho MacOS',
        'Tải xuống cho Linux',

        // Header - URLs (key để dịch URL theo ngôn ngữ)
        'url-product-header-one-lang',
        'url-product-header-two-lang',
        'url-product-header-three-lang',
        'url-product-header-four-lang',
        'url-ban-gia-one-header',
        'url-ban-gia-two-header',
        'url-ban-gia-three-header',
        'url-ban-gia-four-header',
        'url-huong-dan-su-dung-1',
        'url-huong-dan-su-dung-2',
        'url-huong-dan-su-dung-3',
        'url-huong-dan-su-dung-4',
        'url-huong-dan-su-dung-5',
        'url-huong-dan-su-dung-6',
        'url-tai-lieu-ho-tro-1',
        'url-tai-lieu-ho-tro-2',
        'url-tai-lieu-ho-tro-3',
        'url-tai-lieu-ho-tro-4',
        'url-giai-phap-1',
        'url-giai-phap-2',
        'url-giai-phap-3',
        'url-giai-phap-4',
        'url-giai-phap-5',
        'url-giai-phap-6',

        // Footer
        'SẢN PHẨM',
        'DANH MỤC',
        'CHÍNH SÁCH',
        'CÔNG TY',
        'CÔNG CỤ MIỄN PHÍ',
        'KẾT NỐI VỚI 9PROXY',
        'Bạn cần hỗ trợ? Đội ngũ hỗ trợ của chúng tôi luôn sẵn sàng -',
        'support@9proxy.com',

        // Trang chủ / Category
        'Bài đăng mới nhất',
        'Nổi bật nhất',
        'Không có bài viết nào.',
        'Tất cả',

        // Sidebar
        'Tìm kiếm',

        // Single post
        'Tác giả',
        'Mục lục',
        'Có thể bạn quan tâm',
        'Xem tất cả',
        'Learn more about',

        // Author page
        "Hello, I'm",
        'Một số bài viết mới của tôi',
        "This author hasn't published any posts yet.",

        // Authors listing
        'Meet our authors',
        'Learn more',
    );

    foreach ($strings as $string) {
        pll_register_string($string, $string, $group);
    }
}


// Flush rewrite rules on theme activation
function proxy_flush_rewrite_rules()
{
    proxy_custom_rewrite_rules();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'proxy_flush_rewrite_rules');

// Get category hierarchy for sidebar from WordPress
function proxy_get_category_tree()
{
    $categories_tree = array();

    // Add "Tất cả" item
    $categories_tree[] = array(
        'name' => pll__('Tất cả'),
        'slug' => '',
        'icon' => '',
        'url' => home_url('/'),
        'term_id' => 0
    );

    // Get all parent categories (categories with no parent)
    $parent_categories = get_categories(array(
        'parent' => 0,
        'hide_empty' => false,
        'orderby' => 'term_id',
        'order' => 'ASC'
    ));

    // Icon mapping for categories
    $icon_map = array(
        'tin-cong-nghe' => 'fa-newspaper',
        's-games' => 'fa-gamepad',
        'tu-van' => 'fa-comments',
        'tren-tay' => 'fa-hand-pointer',
        'danh-gia' => 'fa-star',
        'thu-thuat-hoi-dap' => 'fa-question-circle',
        'khuyen-mai' => 'fa-bullhorn',
        'tuyen-dung' => 'fa-user-tie'
    );

    foreach ($parent_categories as $parent_cat) {
        $cat_data = array(
            'name' => $parent_cat->name,
            'slug' => $parent_cat->slug,
            'icon' => isset($icon_map[$parent_cat->slug]) ? $icon_map[$parent_cat->slug] : 'fa-folder',
            'url' => get_category_link($parent_cat->term_id),
            'term_id' => $parent_cat->term_id
        );

        // Get child categories
        $child_categories = get_categories(array(
            'parent' => $parent_cat->term_id,
            'hide_empty' => false,
            'orderby' => 'term_id',
            'order' => 'ASC'
        ));

        if (!empty($child_categories)) {
            $cat_data['children'] = array();
            foreach ($child_categories as $child_cat) {
                $cat_data['children'][] = array(
                    'name' => $child_cat->name,
                    'slug' => $child_cat->slug,
                    'url' => get_category_link($child_cat->term_id),
                    'term_id' => $child_cat->term_id
                );
            }
        }

        $categories_tree[] = $cat_data;
    }

    return $categories_tree;
}

// Get current category information
function proxy_get_current_category_info()
{
    if (is_category()) {
        $category = get_queried_object();
        $parent_cat = null;

        if ($category->parent != 0) {
            $parent_cat = get_category($category->parent);
        }

        return array(
            'is_category' => true,
            'category' => $category,
            'parent' => $parent_cat,
            'is_child' => ($category->parent != 0)
        );
    }

    return array(
        'is_category' => false
    );
}

// AJAX: Load posts by category
function proxy_load_posts()
{
    check_ajax_referer('proxy_nonce', 'nonce');

    $category_input = isset($_POST['category']) ? wp_unslash($_POST['category']) : '';
    $category = is_scalar($category_input) ? sanitize_title((string) $category_input) : '';

    $page_input = isset($_POST['page']) ? wp_unslash($_POST['page']) : 1;
    $page_number = is_scalar($page_input) ? filter_var((string) $page_input, FILTER_VALIDATE_INT) : false;
    $paged = false !== $page_number ? max(1, $page_number) : 1;

    $args = array(
        'posts_per_page' => 9, // Changed from 6 to 9
        'paged' => $paged,
        'post_status' => 'publish'
    );

    if (!empty($category)) {
        $args['category_name'] = $category;
    }

    $query = new WP_Query($args);

    $response = array(
        'success' => true,
        'posts' => array(),
        'max_pages' => $query->max_num_pages
    );

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $response['posts'][] = array(
                'id' => get_the_ID(),
                'title' => get_the_title(),
                'url' => get_permalink(),
                'image' => get_the_post_thumbnail_url(get_the_ID(), 'post-card'),
                'category' => get_the_category()[0]->name ?? 'PROXY SERVERS',
                'date' => get_the_date('M d, Y')
            );
        }
        wp_reset_postdata();
    }

    wp_send_json($response);
}
add_action('wp_ajax_proxy_load_posts', 'proxy_load_posts');
add_action('wp_ajax_nopriv_proxy_load_posts', 'proxy_load_posts');

// Get featured posts with fallback to most viewed
function proxy_get_featured_posts($category_slug, $limit = 4)
{
    // First, try to get featured posts
    $featured_args = array(
        'posts_per_page' => $limit,
        'category_name' => $category_slug,
        'meta_key' => 'featured_post',
        'meta_value' => '1',
        'post_status' => 'publish'
    );

    $featured_query = new WP_Query($featured_args);
    $featured_posts = array();

    if ($featured_query->have_posts()) {
        while ($featured_query->have_posts()) {
            $featured_query->the_post();
            $featured_posts[] = get_post();
        }
        wp_reset_postdata();
    }

    $posts_needed = $limit - count($featured_posts);

    // If we need more posts, get posts by view count
    if ($posts_needed > 0) {
        $exclude_ids = array_map(function ($post) {
            return $post->ID;
        }, $featured_posts);

        $popular_args = array(
            'posts_per_page' => $posts_needed,
            'category_name' => $category_slug,
            'post_status' => 'publish',
            'post__not_in' => $exclude_ids,
            'meta_key' => 'post_views_count',
            'orderby' => 'meta_value_num',
            'order' => 'DESC'
        );

        $popular_query = new WP_Query($popular_args);

        if ($popular_query->have_posts()) {
            while ($popular_query->have_posts()) {
                $popular_query->the_post();
                $featured_posts[] = get_post();
            }
            wp_reset_postdata();
        }

        // If still not enough posts (no view count), get latest posts
        if (count($featured_posts) < $limit) {
            $remaining_needed = $limit - count($featured_posts);
            $all_exclude_ids = array_map(function ($post) {
                return $post->ID;
            }, $featured_posts);

            $latest_args = array(
                'posts_per_page' => $remaining_needed,
                'category_name' => $category_slug,
                'post_status' => 'publish',
                'post__not_in' => $all_exclude_ids,
                'orderby' => 'date',
                'order' => 'DESC'
            );

            $latest_query = new WP_Query($latest_args);

            if ($latest_query->have_posts()) {
                while ($latest_query->have_posts()) {
                    $latest_query->the_post();
                    $featured_posts[] = get_post();
                }
                wp_reset_postdata();
            }
        }
    }

    return $featured_posts;
}

// Track post views
function proxy_set_post_views($post_id)
{
    global $wpdb;

    $post_id = absint($post_id);
    if (!$post_id) {
        return;
    }

    $count_key = 'post_views_count';
    $increment_sql = $wpdb->prepare(
        "UPDATE {$wpdb->postmeta} SET meta_value = CAST(meta_value AS UNSIGNED) + 1 WHERE post_id = %d AND meta_key = %s",
        $post_id,
        $count_key
    );

    if ($wpdb->query($increment_sql) > 0) {
        wp_cache_delete($post_id, 'post_meta');
        return;
    }

    // The first view starts at 1. If another request inserted the row first,
    // increment its value atomically instead.
    if (add_post_meta($post_id, $count_key, '1', true)) {
        return;
    }

    $wpdb->query($increment_sql);
    wp_cache_delete($post_id, 'post_meta');
}

// Get featured posts for home page (all categories)
function proxy_get_home_featured_posts($limit = 5, $language = null)
{
    $limit = max(1, (int) $limit);
    $current_lang = null !== $language
        ? sanitize_key((string) $language)
        : (function_exists('pll_current_language') ? pll_current_language() : '');

    // Keep the homepage selector consistent: one pinned post, then latest posts.
    $featured_args = array(
        'post_type' => 'post',
        'posts_per_page' => 1,
        'meta_key' => 'featured_post',
        'meta_value' => '1',
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
    );

    if ($current_lang) {
        $featured_args['lang'] = $current_lang;
    }

    $featured_query = new WP_Query($featured_args);
    $main_post = null;

    if ($featured_query->have_posts()) {
        $featured_query->the_post();
        $main_post = get_post();
        wp_reset_postdata();
    }

    if (!$main_post) {
        $fallback_args = array(
            'post_type' => 'post',
            'posts_per_page' => 1,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC'
        );

        if ($current_lang) {
            $fallback_args['lang'] = $current_lang;
        }

        $fallback_query = new WP_Query($fallback_args);
        if ($fallback_query->have_posts()) {
            $fallback_query->the_post();
            $main_post = get_post();
            wp_reset_postdata();
        }
    }

    if (!$main_post) {
        return array();
    }

    $featured_posts = array($main_post);
    $side_count = $limit - 1;

    if ($side_count <= 0) {
        return $featured_posts;
    }

    $side_args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => $side_count,
        'orderby' => 'date',
        'order' => 'DESC',
        'post__not_in' => array($main_post->ID)
    );

    if ($current_lang) {
        $side_args['lang'] = $current_lang;
    }

    $side_query = new WP_Query($side_args);
    if ($side_query->have_posts()) {
        while ($side_query->have_posts()) {
            $side_query->the_post();
            $featured_posts[] = get_post();
        }
        wp_reset_postdata();
    }

    return $featured_posts;
}

// Thêm cột HOT vào danh sách bài viết
add_filter('manage_posts_columns', function ($columns) {
    $columns['featured_post'] = __('Hot', 'your-textdomain');
    return $columns;
});

// Render checkbox trong cột HOT
add_action('manage_posts_custom_column', function ($column, $post_id) {
    if ($column === 'featured_post') {
        $value = get_post_meta($post_id, 'featured_post', true);
        $checked = $value == '1' ? 'checked' : '';
        echo '<input type="checkbox" class="toggle-hot" data-id="' . $post_id . '" ' . $checked . ' />';
    }
}, 10, 2);

// AJAX cập nhật HOT post
add_action('wp_ajax_toggle_hot_post', function () {
    if (
        !isset($_POST['nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'toggle_hot_post')
    ) {
        wp_send_json_error(array('message' => 'Invalid nonce.'), 403);
    }

    $post_id = isset($_POST['post_id']) ? absint(wp_unslash($_POST['post_id'])) : 0;
    $post = $post_id ? get_post($post_id) : null;

    if (!$post || 'post' !== $post->post_type) {
        wp_send_json_error(array('message' => 'Invalid post.'), 400);
    }

    if (!current_user_can('edit_post', $post_id)) {
        wp_send_json_error(array('message' => 'You cannot edit this post.'), 403);
    }

    $state = isset($_POST['state']) ? sanitize_text_field(wp_unslash($_POST['state'])) : '';
    if (!in_array($state, array('0', '1'), true)) {
        wp_send_json_error(array('message' => 'Invalid state.'), 400);
    }

    update_post_meta($post_id, 'featured_post', $state);
    wp_send_json_success();
});

add_action('admin_footer', function () {
?>
    <script>
        (function($) {
            const toggleHotPostNonce = <?php echo wp_json_encode(wp_create_nonce('toggle_hot_post')); ?>;

            $(document).on('change', '.toggle-hot', function() {
                const postId = $(this).data('id');
                const state = $(this).is(':checked') ? '1' : '0';

                $.post(ajaxurl, {
                    action: 'toggle_hot_post',
                    post_id: postId,
                    state: state,
                    nonce: toggleHotPostNonce
                });
            });
        })(jQuery);
    </script>
<?php
});

function proxy_auto_inject_captions($content)
{
    if (is_admin() || empty($content)) {
        return $content;
    }

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);

    if (! $dom->loadHTML('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />' . $content)) {
        libxml_clear_errors();
        return $content;
    }

    $images = $dom->getElementsByTagName('img');
    if (0 === $images->length) {
        libxml_clear_errors();
        return $content;
    }

    $img_nodes = array();
    foreach ($images as $img_node) {
        $img_nodes[] = $img_node;
    }

    foreach ($img_nodes as $img_node) {
        $src = $img_node->getAttribute('src');
        if (empty($src)) {
            continue;
        }

        $attachment_id = attachment_url_to_postid($src);
        $caption_text  = '';

        if ($attachment_id) {
            $caption_text = get_post_field('post_excerpt', $attachment_id);
        }

        if ('' === trim($caption_text)) {
            $caption_text = $img_node->getAttribute('caption');
        }

        if ('' === trim($caption_text)) {
            $caption_text = $img_node->getAttribute('alt');
        }

        if ('' === trim($caption_text)) {
            continue;
        }

        $figure = $img_node->parentNode;
        if (! $figure || 'figure' !== strtolower($figure->nodeName)) {
            $figure = $dom->createElement('figure');
            $figure->setAttribute('class', 'auto-caption');
            $img_node->parentNode->replaceChild($figure, $img_node);
            $figure->appendChild($img_node);
        } else {
            $existing_figcaptions = $figure->getElementsByTagName('figcaption');
            if ($existing_figcaptions->length > 0) {
                continue;
            }
        }

        $figcaption = $dom->createElement('figcaption');
        $figcaption->appendChild($dom->createTextNode($caption_text));
        $figure->appendChild($figcaption);
    }

    $updated_content = '';
    $body            = $dom->getElementsByTagName('body')->item(0);

    if ($body) {
        foreach ($body->childNodes as $child) {
            $updated_content .= $dom->saveHTML($child);
        }
    }

    libxml_clear_errors();

    return $updated_content ?: $content;
}
add_filter('the_content', 'proxy_auto_inject_captions', 12);


/**
 * Lấy số trang hiện tại - hỗ trợ cả 'paged' và 'page'
 */
function proxy_get_paged()
{
    $paged = 1;

    if (get_query_var('paged')) {
        $paged = get_query_var('paged');
    } elseif (get_query_var('page')) {
        $paged = get_query_var('page');
    }

    return max(1, (int)$paged);
}

/**
 * Tính tổng số trang dựa trên WP_Query
 */
function proxy_get_total_pages($query)
{
    if (!$query || !($query instanceof WP_Query)) {
        return 1;
    }

    return max(1, (int)$query->max_num_pages);
}

/**
 * Tính tổng số trang cho category/search (dùng main query)
 */
function proxy_get_main_query_total_pages()
{
    global $wp_query;
    return max(1, (int)$wp_query->max_num_pages);
}

/**
 * Redirect về trang đúng nếu user truy cập page không tồn tại
 */
function proxy_maybe_redirect_pagination($current_page, $total_pages)
{
    if ($current_page <= $total_pages) {
        return;
    }

    $redirect_url = '';
    $lang_prefix = '';

    if (function_exists('pll_current_language')) {
        $current_lang = pll_current_language();
        if ($current_lang) {
            $lang_prefix = '/' . $current_lang;
        }
    }

    if (is_author()) {
        // AUTHOR PAGE
        $author_id = get_query_var('author');
        $author_data = get_userdata($author_id);

        if ($author_data) {
            $author_slug = $author_data->user_nicename;

            // Map author base slug theo ngôn ngữ
            $author_base_slugs = array('en' => 'author', 'vi' => 'tac-gia', 'zh' => 'zuozhe');
            $current_lang_code = function_exists('pll_current_language') ? pll_current_language() : 'en';
            $author_base  = isset($author_base_slugs[$current_lang_code]) ? $author_base_slugs[$current_lang_code] : 'author';
            $default_lang = function_exists('pll_default_language') ? pll_default_language() : 'en';
            $url_prefix   = ($current_lang_code && $current_lang_code !== $default_lang) ? '/' . $current_lang_code : '';

            $base_url = home_url($url_prefix . '/' . $author_base . '/' . $author_slug . '/');

            if ($total_pages == 1) {
                $redirect_url = $base_url;
            } else {
                $redirect_url = $base_url . 'page/' . $total_pages . '/';
            }
        }
    } elseif (is_category()) {
        $category = get_queried_object();
        if ($total_pages == 1) {
            $redirect_url = get_category_link($category->term_id);
        } else {
            $redirect_url = get_category_link($category->term_id) . 'page/' . $total_pages . '/';
        }
    } elseif (is_search()) {
        $search_query = get_search_query();
        $base_url = home_url($lang_prefix . '/');

        if ($total_pages == 1) {
            $redirect_url = $base_url . '?s=' . urlencode($search_query);
        } else {
            $redirect_url = $base_url . 'page/' . $total_pages . '/?s=' . urlencode($search_query);
        }
    } else {
        if ($total_pages == 1) {
            $redirect_url = home_url($lang_prefix . '/');
        } else {
            $redirect_url = home_url($lang_prefix . '/page/' . $total_pages . '/');
        }
    }

    if ($redirect_url) {
        wp_redirect($redirect_url, 301);
        exit;
    }
}


function proxy_render_pagination($current_page, $total_pages, $range = 2, $page_type = '')
{
    if ($total_pages <= 1) {
        return;
    }

    $current_page = max(1, min($current_page, $total_pages));
    $start = max(1, $current_page - $range);
    $end = min($total_pages, $current_page + $range);

    // Thêm class dựa vào page type
    $pagination_class = 'pagination';
    if ($page_type === 'author') {
        $pagination_class .= ' pagination-center';
    }

?>
    <div class="pagination">
        <button
            class="pagination-btn prev"
            <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>
            data-page="<?php echo max(1, $current_page - 1); ?>"
            aria-label="Previous page">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <?php
        if ($start > 1) {
        ?>
            <button class="pagination-btn <?php echo ($current_page == 1) ? 'active' : ''; ?>" data-page="1">1</button>
            <?php
            if ($start > 2) {
                echo '<button class="pagination-btn dots" disabled>...</button>';
            }
        }

        for ($i = $start; $i <= $end; $i++) {
            ?>
            <button class="pagination-btn <?php echo ($i == $current_page) ? 'active' : ''; ?>" data-page="<?php echo $i; ?>">
                <?php echo $i; ?>
            </button>
        <?php
        }

        if ($end < $total_pages) {
            if ($end < $total_pages - 1) {
                echo '<button class="pagination-btn dots" disabled>...</button>';
            }
        ?>
            <button class="pagination-btn <?php echo ($current_page == $total_pages) ? 'active' : ''; ?>" data-page="<?php echo $total_pages; ?>">
                <?php echo $total_pages; ?>
            </button>
        <?php
        }
        ?>

        <button
            class="pagination-btn next"
            <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>
            data-page="<?php echo min($total_pages, $current_page + 1); ?>"
            aria-label="Next page">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>
<?php
}


function proxy_posts_per_page($query)
{
    if (!is_admin() && $query->is_main_query()) {
        if ($query->is_category()) {
            $query->set('posts_per_page', 9);
        }
    }
}
add_action('pre_get_posts', 'proxy_posts_per_page');


function proxy_add_query_vars($vars)
{
    $vars[] = 'paged';
    return $vars;
}
add_filter('query_vars', 'proxy_add_query_vars');


function proxy_fix_pagination_query($query)
{
    // Chỉ áp dụng cho main query, không phải admin
    if (!$query->is_main_query() || is_admin()) {
        return;
    }

    $paged = (int) $query->get('paged');
    if ($paged <= 0) {
        return;
    }

    $author_name = $query->get('author_name');
    $author_id = (int) $query->get('author');
    $author = null;

    if ($author_id > 0) {
        $author = get_userdata($author_id);
    } elseif (!empty($author_name)) {
        $author = get_user_by('slug', $author_name);
    }

    if ($author) {
        $query->is_404 = false;
        $query->is_home = false;
        $query->is_front_page = false;
        $query->is_author = true;

        if ($author_id <= 0) {
            $query->set('author', $author->ID);
        }
    } elseif (
        $query->is_home() ||
        $query->is_front_page() ||
        $query->is_category() ||
        $query->is_search()
    ) {
        $query->is_404 = false;
    } else {
        return;
    }

    status_header(200);
}
add_action('parse_query', 'proxy_fix_pagination_query');

/**
 * FIX: Template redirect - Đảm bảo không redirect về 404
 */
function proxy_prevent_404_redirect()
{
    global $wp_query;

    if (!($wp_query instanceof WP_Query)) {
        return;
    }

    $paged = (int) $wp_query->get('paged');
    if ($paged <= 0 || !$wp_query->is_404) {
        return;
    }

    $author_name = $wp_query->get('author_name');
    $author_id = (int) $wp_query->get('author');
    $author = null;

    if ($author_id > 0) {
        $author = get_userdata($author_id);
    } elseif (!empty($author_name)) {
        $author = get_user_by('slug', $author_name);
    }

    if ($author) {
        $wp_query->is_404 = false;
        $wp_query->is_author = true;
        $wp_query->is_home = false;
        $wp_query->is_front_page = false;
    } elseif (
        $wp_query->is_home() ||
        $wp_query->is_front_page() ||
        $wp_query->is_category() ||
        $wp_query->is_search()
    ) {
        $wp_query->is_404 = false;
    } else {
        return;
    }

    status_header(200);
}
add_action('template_redirect', 'proxy_prevent_404_redirect', 1);




/**
 * Tự động trim và làm sạch search query
 */
function proxy_sanitize_search_query($query)
{
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $search_term = get_query_var('s');

        if (!empty($search_term)) {
            $search_term = trim($search_term);

            // 2. Loại bỏ nhiều khoảng trắng liên tiếp thành 1
            $search_term = preg_replace('/\s+/', ' ', $search_term);

            // 3. Set lại search query đã làm sạch
            $query->set('s', $search_term);

            // 4. Nếu search term rỗng sau khi trim, redirect về home
            if (empty($search_term)) {
                wp_redirect(home_url('/'));
                exit;
            }
        }
    }
}
add_action('pre_get_posts', 'proxy_sanitize_search_query', 5);


function proxy_redirect_clean_search()
{
    if (is_search()) {
        $search_term = get_query_var('s');
        $original_term = isset($_GET['s']) ? wp_unslash($_GET['s']) : '';

        // Nếu search term có khoảng trắng đầu/cuối hoặc nhiều khoảng trắng
        if (!empty($original_term) && $original_term !== trim(preg_replace('/\s+/', ' ', $original_term))) {
            $clean_term = trim(preg_replace('/\s+/', ' ', $original_term));

            // Lấy language prefix nếu có
            $search_base_url = function_exists('pll_home_url') ? pll_home_url() : home_url('/');

            // Redirect về URL sạch
            $clean_url = add_query_arg('s', $clean_term, $search_base_url);
            wp_redirect($clean_url, 301);
            exit;
        }
    }
}
add_action('template_redirect', 'proxy_redirect_clean_search', 1);

/**
 * BONUS: Tối ưu search query - Tìm kiếm chính xác hơn
 * Tìm trong: title, content, excerpt
 */
function proxy_improve_search_query($search, $query)
{
    global $wpdb;

    // Chỉ áp dụng cho main query và search
    if (!$query->is_main_query() || !$query->is_search()) {
        return $search;
    }

    $search_term = $query->get('s');

    if (empty($search_term)) {
        return $search;
    }

    // Làm sạch search term
    $search_term = trim($search_term);
    $search_term = preg_replace('/\s+/', ' ', $search_term);

    // Tách thành các từ để tìm kiếm tốt hơn
    $search_words = explode(' ', $search_term);

    $search_conditions = array();

    foreach ($search_words as $word) {
        if (strlen($word) >= 2) { // Chỉ tìm từ có ít nhất 2 ký tự
            $like = '%' . $wpdb->esc_like($word) . '%';
            $search_conditions[] = $wpdb->prepare(
                "({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_content LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s)",
                $like,
                $like,
                $like
            );
        }
    }

    if (!empty($search_conditions)) {
        $search = ' AND (' . implode(' AND ', $search_conditions) . ') ';
    }

    return $search;
}
add_filter('posts_search', 'proxy_improve_search_query', 10, 2);

/**
 * BONUS: Set posts per page cho search results
 */
function proxy_search_posts_per_page($query)
{
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $query->set('posts_per_page', 12); // Hiển thị 12 kết quả mỗi trang
		$query->set('post_type', 'post'); // Chỉ tìm bài viết, không tìm page hay author

    }
}
add_action('pre_get_posts', 'proxy_search_posts_per_page', 10);

/**
 * Remove trailing separator from Home page title only
 */
add_filter('rank_math/frontend/title', function ($title) {
    if (is_front_page() && is_home()) {
        // CHỈ áp dụng cho trang Home, loại bỏ dấu - thừa
        $title = rtrim($title, ' -');
    }
    return $title;
}, 20);



/**
 * Bổ sung filter tùy chỉnh cho truy vấn danh sách bài viết trong admin.
 *
 * @param WP_Query $query Main query instance.
 */
function nineproxy_filter_posts_admin_query($query)
{
    if (! is_admin() || ! $query->is_main_query()) {
        return;
    }

    $request_post_type = isset($_GET['post_type']) ? sanitize_key($_GET['post_type']) : 'post';
    $query_post_type   = $query->get('post_type');
    $current_post_type = $query_post_type ? $query_post_type : $request_post_type;

    if ('post' !== $current_post_type) {
        return;
    }

    if (function_exists('pll_languages_list')) {
        nineproxy_apply_polylang_admin_filter($query);
    }

    nineproxy_apply_author_admin_filter($query);
}
add_action('pre_get_posts', 'nineproxy_filter_posts_admin_query');

/**
 * Áp điều kiện taxonomy ngôn ngữ (Polylang) vào truy vấn admin.
 *
 * @param WP_Query $query The query instance.
 */
function nineproxy_apply_polylang_admin_filter(WP_Query $query)
{
    if (empty($_GET['pll_filter_lang'])) {
        return;
    }

    $requested_language = sanitize_key(wp_unslash($_GET['pll_filter_lang']));
    $available_languages = pll_languages_list(
        array(
            'fields' => 'slug',
        )
    );

    if (empty($requested_language) || ! in_array($requested_language, (array) $available_languages, true)) {
        return;
    }

    $tax_query   = (array) $query->get('tax_query');
    $tax_query[] = array(
        'taxonomy' => 'language',
        'field'    => 'slug',
        'terms'    => $requested_language,
    );

    $query->set('tax_query', $tax_query);
}

/**
 * Áp điều kiện tác giả vào truy vấn admin.
 *
 * @param WP_Query $query The query instance.
 */
function nineproxy_apply_author_admin_filter(WP_Query $query)
{
    if (empty($_GET['np_filter_author'])) {
        return;
    }

    $author_id = absint(wp_unslash($_GET['np_filter_author']));

    if (! $author_id) {
        return;
    }

    $query->set('author', $author_id);
}

/**
 * Hiển thị dropdown chọn ngôn ngữ ở thanh công cụ danh sách bài viết.
 *
 * @param string $post_type Current post type.
 * @param string $which     Toolbar position.
 */
function nineproxy_posts_list_language_filter($post_type, $which)
{
    if ('post' !== $post_type || 'top' !== $which) {
        return;
    }

    if (! function_exists('pll_the_languages')) {
        return;
    }

    $languages = pll_the_languages(
        array(
            'hide_empty' => 0,
            'raw'        => 1,
        )
    );

    if (empty($languages) || ! is_array($languages)) {
        return;
    }

    $current_lang = isset($_GET['pll_filter_lang']) ? sanitize_key(wp_unslash($_GET['pll_filter_lang'])) : '';
?>
    <label class="screen-reader-text" for="pll-filter-lang"><?php esc_html_e('Filter by language', 'nineproxy'); ?></label>
    <select name="pll_filter_lang" id="pll-filter-lang">
        <option value=""><?php esc_html_e('All languages', 'nineproxy'); ?></option>
        <?php foreach ($languages as $lang) : ?>
            <option value="<?php echo esc_attr($lang['slug']); ?>" <?php selected($current_lang, $lang['slug']); ?>>
                <?php echo esc_html($lang['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
<?php
}
add_action('restrict_manage_posts', 'nineproxy_posts_list_language_filter', 20, 2);

/**
 * Hiển thị dropdown chọn tác giả ở thanh công cụ danh sách bài viết.
 *
 * @param string $post_type Current post type.
 * @param string $which     Toolbar position.
 */
function nineproxy_posts_list_author_filter($post_type, $which)
{
    if ('post' !== $post_type || 'top' !== $which) {
        return;
    }

    $current_author = isset($_GET['np_filter_author']) ? absint(wp_unslash($_GET['np_filter_author'])) : 0;
?>
    <label class="screen-reader-text" for="np-filter-author"><?php esc_html_e('Filter by author', 'nineproxy'); ?></label>
<?php
    wp_dropdown_users(
        array(
            'show_option_all' => __('All authors', 'nineproxy'),
            'name'            => 'np_filter_author',
            'id'              => 'np-filter-author',
            'selected'        => $current_author,
            'include_selected' => true,
            'show'            => 'display_name',
            'who'             => 'authors',
        )
    );
}
add_action('restrict_manage_posts', 'nineproxy_posts_list_author_filter', 25, 2);


/**
 * Add this code to your functions.php file
 */

// 1. Register Post Description Meta Box
function proxy_add_post_description_metabox()
{
    add_meta_box(
        'post_description_metabox',
        'Mô tả bài viết (Description)',
        'proxy_post_description_metabox_callback',
        'post',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'proxy_add_post_description_metabox');

// 2. Meta Box Callback - Display textarea
function proxy_post_description_metabox_callback($post)
{
    wp_nonce_field('post_description_nonce', 'post_description_nonce');
    $value = get_post_meta($post->ID, 'post_description', true);
?>
    <div style="padding: 10px 0;">
        <textarea
            name="post_description"
            id="post_description"
            rows="4"
            style="width: 100%; padding: 8px; font-size: 14px; line-height: 1.6;"
            placeholder="Nhập mô tả ngắn cho bài viết (2-3 câu, khoảng 150-200 ký tự)"><?php echo esc_textarea($value); ?></textarea>
        <p style="color: #666; font-size: 13px; margin: 8px 0 0 0;">
            <strong>Gợi ý:</strong> Mô tả ngắn gọn nội dung chính của bài viết. Độ dài nên từ 150-200 ký tự để hiển thị tốt.
        </p>
        <p style="color: #999; font-size: 12px; margin: 5px 0 0 0;">
            Ký tự hiện tại: <strong id="desc-char-count">0</strong>
        </p>
    </div>

    <script>
        jQuery(document).ready(function($) {
            var textarea = $('#post_description');
            var counter = $('#desc-char-count');

            function updateCounter() {
                var count = textarea.val().length;
                counter.text(count);

                if (count > 250) {
                    counter.css('color', '#dc3232');
                } else if (count > 200) {
                    counter.css('color', '#f0ad4e');
                } else if (count >= 150) {
                    counter.css('color', '#46b450');
                } else {
                    counter.css('color', '#999');
                }
            }

            textarea.on('input', updateCounter);
            updateCounter();
        });
    </script>
<?php
}

function proxy_save_post_description_metabox($post_id)
{
    if (!isset($_POST['post_description_nonce'])) return;
    if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['post_description_nonce'])), 'post_description_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['post_description'])) {
        $description = sanitize_textarea_field(wp_unslash($_POST['post_description']));
        update_post_meta($post_id, 'post_description', $description);
    } else {
        delete_post_meta($post_id, 'post_description');
    }
}
add_action('save_post', 'proxy_save_post_description_metabox');

// 4. Add column in Posts list
add_filter('manage_posts_columns', function ($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['post_description'] = __('Description', 'proxy');
        }
    }
    return $new_columns;
});

// 5. Display description in Posts list column
add_action('manage_posts_custom_column', function ($column, $post_id) {
    if ($column === 'post_description') {
        $description = get_post_meta($post_id, 'post_description', true);
        if ($description) {
            $trimmed = mb_substr($description, 0, 80);
            echo '<span style="color: #666; font-size: 12px;">' . esc_html($trimmed);
            if (mb_strlen($description) > 80) {
                echo '...';
            }
            echo '</span>';
        } else {
            echo '<span style="color: #ccc; font-size: 12px;">—</span>';
        }
    }
}, 10, 2);

// Add custom fields to user profile
function add_custom_user_profile_fields($user)
{
?>
    <h3>Thông tin tác giả</h3>
    <table class="form-table">
        <tr>
            <th><label for="author_position">Chức danh</label></th>
            <td>
                <input type="text" name="author_position" id="author_position"
                    value="<?php echo esc_attr(get_user_meta($user->ID, 'author_position', true)); ?>"
                    class="regular-text" placeholder="CEO" />
                <p class="description">Ví dụ: CEO, CTO, Marketing Manager, Author...</p>
            </td>
        </tr>
        <tr>
            <th><label for="linkedin">LinkedIn URL</label></th>
            <td>
                <input type="url" name="linkedin" id="linkedin"
                    value="<?php echo esc_attr(get_user_meta($user->ID, 'linkedin', true)); ?>"
                    class="regular-text" placeholder="https://www.linkedin.com/in/username" />
                <p class="description">Link đầy đủ đến profile LinkedIn của bạn</p>
            </td>
        </tr>
    </table>
<?php
}
add_action('show_user_profile', 'add_custom_user_profile_fields');
add_action('edit_user_profile', 'add_custom_user_profile_fields');

// Save custom user profile fields
function save_custom_user_profile_fields($user_id)
{
    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }

    if (isset($_POST['author_position'])) {
        update_user_meta($user_id, 'author_position', sanitize_text_field(wp_unslash($_POST['author_position'])));
    }

    if (isset($_POST['linkedin'])) {
        update_user_meta($user_id, 'linkedin', esc_url_raw(wp_unslash($_POST['linkedin'])));
    }
}
add_action('personal_options_update', 'save_custom_user_profile_fields');
add_action('edit_user_profile_update', 'save_custom_user_profile_fields');
/**
 * =====================================================
 * CUSTOM USER AVATAR (UPLOAD TỪ MÁY, KHÔNG DÙNG GRAVATAR)
 * =====================================================
 */

/* 1. Thêm field upload + preview trong trang Profile */
add_action('show_user_profile', 'proxy_custom_avatar_field');
add_action('edit_user_profile', 'proxy_custom_avatar_field');

function proxy_custom_avatar_field($user)
{
    $avatar = get_user_meta($user->ID, 'proxy_custom_avatar', true);
?>
    <h3>Custom Avatar</h3>
    <table class="form-table">
        <tr>
            <th><label for="proxy_custom_avatar">Upload Avatar</label></th>
            <td>
                <input type="file" name="proxy_custom_avatar" id="proxy_custom_avatar" accept="image/*"><br><br>

                <img
                    id="proxy-avatar-preview"
                    src="<?php echo $avatar ? esc_url($avatar) : get_avatar_url($user->ID, ['size' => 150]); ?>"
                    style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:1px solid #ddd;">

                <p class="description">
                    Upload ảnh từ máy để làm avatar. Ảnh này sẽ được ưu tiên hơn Gravatar.
                </p>
            </td>
        </tr>
    </table>

    <script>
        document.getElementById('proxy_custom_avatar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('proxy-avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        });
    </script>
<?php
}

/* 2. Lưu avatar khi upload */
add_action('personal_options_update', 'proxy_save_custom_avatar');
add_action('edit_user_profile_update', 'proxy_save_custom_avatar');

function proxy_save_custom_avatar($user_id)
{
    if (!current_user_can('edit_user', $user_id)) return;

    if (!empty($_FILES['proxy_custom_avatar']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');

        $upload = wp_handle_upload($_FILES['proxy_custom_avatar'], ['test_form' => false]);

        if (!isset($upload['error']) && isset($upload['url'])) {
            update_user_meta($user_id, 'proxy_custom_avatar', esc_url_raw($upload['url']));
        }
    }
}

/* 3. Ghi đè avatar mặc định của WordPress */
add_filter('get_avatar', 'proxy_use_custom_avatar', 10, 5);
function proxy_use_custom_avatar($avatar, $id_or_email, $size, $default, $alt)
{
    $user = false;

    if (is_numeric($id_or_email)) {
        $user = get_user_by('id', $id_or_email);
    } elseif (is_object($id_or_email) && !empty($id_or_email->user_id)) {
        $user = get_user_by('id', $id_or_email->user_id);
    } elseif (is_object($id_or_email) && isset($id_or_email->comment_author_email)) {
        $user = get_user_by('email', $id_or_email->comment_author_email);
    } elseif (is_string($id_or_email)) {
        $user = get_user_by('email', $id_or_email);
    }

    if ($user) {
        $custom_avatar = get_user_meta($user->ID, 'proxy_custom_avatar', true);
        if ($custom_avatar) {
            return "<img 
                    alt='" . esc_attr($alt) . "' 
                    src='" . esc_url($custom_avatar) . "' 
                    class='avatar avatar-{$size}' 
                    height='{$size}' 
                    width='{$size}' 
                />";
        }
    }

    return $avatar;
}

/* 4. Helper: lấy avatar URL ưu tiên avatar upload */
function proxy_get_user_avatar_url($user_id, $size = 160)
{
    $custom_avatar = get_user_meta($user_id, 'proxy_custom_avatar', true);
    if ($custom_avatar) {
        return esc_url($custom_avatar);
    }
    return get_avatar_url($user_id, ['size' => $size]);
}

// Bắt buộc form profile cho phép upload file
add_action('admin_head', function () {
?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector('#your-profile');
            if (form) {
                form.setAttribute('enctype', 'multipart/form-data');
            }
        });
    </script>
<?php
});

// Ghi đè get_avatar_url để ưu tiên avatar upload
add_filter('get_avatar_url', function ($url, $id_or_email, $args) {
    $user = false;

    if (is_numeric($id_or_email)) {
        $user = get_user_by('id', $id_or_email);
    } elseif (is_object($id_or_email) && !empty($id_or_email->user_id)) {
        $user = get_user_by('id', $id_or_email->user_id);
    } elseif (is_object($id_or_email) && isset($id_or_email->comment_author_email)) {
        // Trường hợp WP_Comment object (guest comment)
        $user = get_user_by('email', $id_or_email->comment_author_email);
    } elseif (is_string($id_or_email)) {
        $user = get_user_by('email', $id_or_email);
    }

    if ($user) {
        $custom_avatar = get_user_meta($user->ID, 'proxy_custom_avatar', true);
        if ($custom_avatar) {
            return esc_url($custom_avatar);
        }
    }

    return $url;
}, 10, 3);

/**
 * Ép WordPress set is_author = true khi nhận diện trang author detail
 * để pll_the_languages filter hoạt động đúng
 */
add_action('wp', function () {
    global $wp_query;

    $author_name = get_query_var('author_name');
    $author_id   = get_query_var('author');

    if (!empty($author_name) || $author_id > 0) {
        $wp_query->is_author    = true;
        $wp_query->is_home      = false;
        $wp_query->is_404       = false;
        $wp_query->is_page      = false;
        $wp_query->is_singular  = false;
    }
}, 1);

/**
 * Fix author page pagination để redirect đúng
 */
add_filter('pll_the_languages', 'fix_author_page_language_switcher', 10, 2);
function fix_author_page_language_switcher($languages, $args)
{
    // DEBUG TẠM - xóa sau khi confirm
    // Map slug trang authors theo từng ngôn ngữ (hardcode vì dùng WP theme template)
    $author_page_slugs = array(
        'en' => 'author',   // default, không có prefix
        'vi' => 'tac-gia',
        'zh' => 'zuozhe',
    );

    $default_lang = function_exists('pll_default_language') ? pll_default_language() : 'en';

    // Lấy author hiện tại
    $author_name = get_query_var('author_name');
    $author_id   = get_query_var('author');

    $is_author_page = is_author() || !empty($author_name) || $author_id > 0;
    if (!$is_author_page) {
        return $languages;
    }

    if (!empty($author_name)) {
        $author_data = get_user_by('slug', $author_name);
    } elseif ($author_id > 0) {
        $author_data = get_userdata($author_id);
    } else {
        return $languages;
    }

    if (!$author_data) {
        return $languages;
    }

    $author_slug = $author_data->user_nicename;
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;

    foreach ($languages as $lang_code => &$lang) {
        $page_slug = isset($author_page_slugs[$lang_code]) ? $author_page_slugs[$lang_code] : 'author';

        if ($lang_code === $default_lang) {
            $base_url = home_url('/' . $page_slug . '/' . $author_slug . '/');
        } else {
            $base_url = home_url('/' . $lang_code . '/' . $page_slug . '/' . $author_slug . '/');
        }

        $lang['url'] = $paged > 1 ? $base_url . 'page/' . $paged . '/' : $base_url;
    }

    return $languages;
}

/**
 * ============================================================================
 * FIX PAGINATION TITLE - ĐỒNG BỘ VỚI LOGIC THỰC TẾ
 * ============================================================================
 */

/**
 * Override Rank Math pagination title để đúng với số trang thực tế
 */
add_filter('rank_math/frontend/title', 'proxy_fix_pagination_title', 99);
function proxy_fix_pagination_title($title)
{
    // Chỉ xử lý khi có pagination
    $paged = proxy_get_paged();
    if ($paged <= 1) {
        return $title;
    }

    global $wp_query;

    // Lấy total pages từ main query
    $total_pages = max(1, $wp_query->max_num_pages);

    // SPECIAL CASE: Author page dùng custom query
    // Cần tính lại total pages dựa trên số bài viết thực tế
    if (is_author()) {
        $author_id = get_query_var('author');
        $count_args = array(
            'author' => $author_id,
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids'
        );
        $count_query = new WP_Query($count_args);
        $total_posts = $count_query->found_posts;
        $total_pages = ceil($total_posts / 5); // 5 posts per page trong author.php
        wp_reset_postdata();
    }

    // Nếu title có pattern "Page X of Y"
    if (preg_match('/Page\s+\d+\s+of\s+\d+/', $title)) {
        // Replace bằng số trang đúng
        $title = preg_replace(
            '/Page\s+(\d+)\s+of\s+\d+/',
            'Page ' . $paged . ' of ' . $total_pages,
            $title
        );
    }

    return $title;
}

/**
 * ALTERNATIVE: Nếu dùng Yoast SEO thay vì Rank Math
 */
add_filter('wpseo_title', 'proxy_fix_yoast_pagination_title', 99);
function proxy_fix_yoast_pagination_title($title)
{
    return proxy_fix_pagination_title($title);
}

/**
 * FIX: Đảm bảo WordPress tính đúng max_num_pages cho home page
 */
add_action('pre_get_posts', 'proxy_adjust_home_pagination', 999);
function proxy_adjust_home_pagination($query)
{
    // Chỉ xử lý main query của home page
    if (!$query->is_main_query() || !$query->is_home() || is_admin()) {
        return;
    }

    // Lấy featured posts để exclude
    $featured_posts = proxy_get_home_featured_posts(5);
    $exclude_ids = array();

    if (!empty($featured_posts)) {
        foreach ($featured_posts as $fp) {
            $exclude_ids[] = $fp->ID;
        }
        $query->set('post__not_in', $exclude_ids);
    }

    // Set posts per page
    $query->set('posts_per_page', 9);
}

/**
 * FIX: Set posts per page cho author archive
 */
add_action('pre_get_posts', 'proxy_adjust_author_pagination', 999);
function proxy_adjust_author_pagination($query)
{
    // Chỉ xử lý main query của author page
    if (!$query->is_main_query() || !$query->is_author() || is_admin()) {
        return;
    }

    // Set posts per page cho author page
    $query->set('posts_per_page', 5);
}

/**
 * QUAN TRỌNG: Xóa filter cũ nếu conflict
 */
remove_filter('rank_math/frontend/title', 'proxy_remove_home_title_separator', 20);

/**
 * Kết hợp với filter cũ - chỉ remove separator ở page 1
 */
add_filter('rank_math/frontend/title', function ($title) {
    $paged = proxy_get_paged();

    // Chỉ remove separator ở trang đầu tiên của home
    if (is_front_page() && is_home() && $paged == 1) {
        $title = rtrim($title, ' -');
    }

    return $title;
}, 20);

add_filter('rank_math/frontend/canonical', function ($canonical) {
    if (
        is_front_page() &&
        proxy_get_paged() <= 1 &&
        function_exists('pll_home_url') &&
        function_exists('pll_current_language')
    ) {
        $localized_home = pll_home_url(pll_current_language());
        if ($localized_home) {
            return $localized_home;
        }
    }

    return $canonical;
}, 20);

/**
 * Return a valid destination for the translated URLs used by the header menu.
 * Untranslated Polylang keys must never be emitted as relative href values.
 */
function proxy_get_header_destination($string_key)
{
    $fallbacks = array(
        'url-product-header-one-lang'   => 'https://9proxy.com/residential-proxy-ip',
        'url-product-header-two-lang'   => 'https://9proxy.com/residential-proxy-gb',
        'url-product-header-three-lang' => 'https://9proxy.com/tools/browser-fingerprinting-test',
        'url-product-header-four-lang'  => 'https://9proxy.com/web-proxy',
        'url-ban-gia-one-header'        => 'https://9proxy.com/residential-proxy-ip',
        'url-ban-gia-two-header'        => 'https://9proxy.com/residential-proxy-gb',
        'url-ban-gia-three-header'      => 'https://9proxy.com/pricing',
        'url-ban-gia-four-header'       => 'https://9proxy.com/pricing',
        'url-huong-dan-su-dung-1'       => 'https://docs.9proxy.com/getting-started/residential-proxy-by-ips',
        'url-huong-dan-su-dung-2'       => 'https://docs.9proxy.com/',
        'url-huong-dan-su-dung-3'       => 'https://docs.9proxy.com/api-references/proxy-api',
        'url-huong-dan-su-dung-4'       => 'https://docs.9proxy.com/',
        'url-huong-dan-su-dung-5'       => 'https://docs.9proxy.com/billing-and-payment/cryptocurrency',
        'url-huong-dan-su-dung-6'       => 'https://docs.9proxy.com/',
        'url-tai-lieu-ho-tro-1'         => 'https://docs.9proxy.com/',
        'url-tai-lieu-ho-tro-2'         => 'https://docs.9proxy.com/changelog',
        'url-tai-lieu-ho-tro-3'         => 'https://9proxy.com/contact-us',
        'url-tai-lieu-ho-tro-4'         => 'https://9proxy.com/partners',
        'url-giai-phap-1'               => 'https://9proxy.com/solutions/price-aggregation',
        'url-giai-phap-2'               => 'https://9proxy.com/solutions/serp-seo',
        'url-giai-phap-3'               => 'https://9proxy.com/solutions/digital-marketing',
        'url-giai-phap-4'               => 'https://9proxy.com/solutions/data-scraping',
        'url-giai-phap-5'               => 'https://9proxy.com/solutions/ad-tech',
        'url-giai-phap-6'               => 'https://9proxy.com/solutions/market-research',
    );

    $destination = function_exists('pll__') ? trim((string) pll__($string_key)) : '';
    if ($destination === '' || $destination === $string_key) {
        $destination = isset($fallbacks[$string_key]) ? $fallbacks[$string_key] : home_url('/');
    } elseif (!preg_match('~^https?://~i', $destination)) {
        $destination = home_url('/' . ltrim($destination, '/'));
    }

    return esc_url($destination);
}

/**
 * Provide Article structured data for posts when neither SEO plugin supplies it.
 * The schema plugin may disable Rank Math output site-wide, so emit only the
 * missing BlogPosting entity and leave its Organization schema untouched.
 */
add_action('wp_head', 'proxy_output_blogposting_schema', 20);
function proxy_output_blogposting_schema()
{
    if (!is_singular('post') || post_password_required()) {
        return;
    }

    $post_id = get_queried_object_id();
    $post = get_post($post_id);
    if (!$post instanceof WP_Post) {
        return;
    }

    // Respect any explicit Rank Math schema attached to the post.
    $rank_math_schemas = get_post_meta($post_id, 'rank_math_schema', true);
    if (!empty($rank_math_schemas) || metadata_exists('post', $post_id, 'rank_math_rich_snippet')) {
        return;
    }

    // Respect a BlogPosting/Article schema configured in Schema & Structured Data.
    if (function_exists('saswp_get_all_schema_posts')) {
        $saswp_schemas = saswp_get_all_schema_posts();
        foreach ((array) $saswp_schemas as $saswp_schema) {
            $schema_type = isset($saswp_schema['schema_type']) ? strtolower((string) $saswp_schema['schema_type']) : '';
            if (in_array($schema_type, array('article', 'blogposting', 'newsarticle'), true)) {
                return;
            }
        }
    }

    $canonical = get_permalink($post_id);
    $title = trim(wp_strip_all_tags(get_the_title($post_id)));
    if (!$canonical || $title === '') {
        return;
    }

    $description = get_post_meta($post_id, 'post_description', true);
    if (!$description) {
        $description = get_the_excerpt($post_id);
    }
    $description = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($description)));

    $author_id = (int) $post->post_author;
    $author = array(
        '@type' => 'Person',
        'name'  => trim(wp_strip_all_tags(get_the_author_meta('display_name', $author_id))),
        'url'   => esc_url_raw(get_author_posts_url($author_id)),
    );

    $schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'BlogPosting',
        '@id'             => $canonical . '#blogposting',
        'headline'        => $title,
        'url'             => $canonical,
        'datePublished'   => get_post_time('c', false, $post_id),
        'dateModified'    => get_post_modified_time('c', false, $post_id),
        'author'          => $author,
        'publisher'       => array(
            '@type' => 'Organization',
            // Use the stored value so entities are not pre-escaped in JSON-LD.
            'name'  => trim(wp_strip_all_tags(html_entity_decode((string) get_option('blogname'), ENT_QUOTES | ENT_HTML5, get_bloginfo('charset') ?: 'UTF-8'))),
            'url'   => home_url('/'),
        ),
        'mainEntityOfPage' => array(
            '@type' => 'WebPage',
            '@id'   => $canonical,
        ),
    );

    if ($description !== '') {
        $schema['description'] = $description;
    }

    $thumbnail_id = get_post_thumbnail_id($post_id);
    $image_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'full') : false;
    if ($image_url) {
        $schema['image'] = array(esc_url_raw($image_url));
    }

    echo '<script type="application/ld+json" class="theme-blogposting-schema">' .
        wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) .
        '</script>' . "\n";
}

/**
 * ============================================================================
 * CUSTOM POST PERMALINK: Thêm category slug vào URL bài viết
 * Từ: /en/post-slug/ hoặc /post-slug/ (ngôn ngữ mặc định)
 * Thành: /en/category-slug/post-slug/ hoặc /category-slug/post-slug/
 * ============================================================================
 */

/**
 * 1. Thay đổi permalink của post để chèn category slug vào giữa
 */
add_filter('post_link', 'proxy_add_category_to_permalink', 10, 3);
function proxy_add_category_to_permalink($permalink, $post, $leavename)
{
    if (get_post_status($post->ID) !== 'publish') {
        return $permalink;
    }

    $categories = get_the_category($post->ID);
    if (empty($categories)) {
        return $permalink;
    }

    $category_slug = $categories[0]->slug;
    $post_slug = $leavename ? '%postname%' : $post->post_name;

    $parsed = parse_url($permalink);
    $full_path = $parsed['path']; // Ví dụ: /blog9proxy/post-slug/ hoặc /blog9proxy/vi/post-slug/

    // Lấy home_path từ siteurl (không có lang prefix của Polylang)
    // home_url() có thể trả về /blog9proxy/vi/ khi đang ở ngôn ngữ vi
    // get_option('siteurl') luôn trả về URL gốc không có lang prefix
    $home_path = rtrim(parse_url(get_option('siteurl'), PHP_URL_PATH), '/');

    // Tách phần path SAU home_path ra để xử lý
    // Ví dụ: full_path = /blog9proxy/post-slug/ → relative_path = /post-slug/
    if ($home_path !== '' && strpos($full_path, $home_path) === 0) {
        $relative_path = substr($full_path, strlen($home_path));
    } else {
        $relative_path = $full_path;
    }

    // GUARD: Kiểm tra relative_path đã có /{lang?}/{category_slug}/{post_slug}/ chưa
    if (preg_match('#/' . preg_quote($category_slug, '#') . '/' . preg_quote($post_slug, '#') . '/?$#', $relative_path)) {
        return $permalink; // Đã đúng format, không chèn nữa
    }

    // Thay thế trên relative_path: chỉ inject category ngay trước post_slug
    // giữ nguyên mọi prefix (lang, v.v.) phía trước
    $new_relative = preg_replace(
        '#/' . preg_quote($post_slug, '#') . '/?$#',
        '/' . $category_slug . '/' . $post_slug . '/',
        $relative_path
    );

    if ($new_relative === $relative_path) {
        return $permalink;
    }

    // Ghép lại: scheme + host + [port] + home_path + new_relative
    $new_permalink = $parsed['scheme'] . '://' . $parsed['host'];
    if (isset($parsed['port'])) {
        $new_permalink .= ':' . $parsed['port'];
    }
    $new_permalink .= $home_path . $new_relative;

    return $new_permalink;
}

/**
 * 2. Rewrite rules để WordPress nhận diện URL mới
 *    Xử lý cả 2 trường hợp: có và không có language prefix
 */
/**
 * Rewrite rules cho author URL theo từng ngôn ngữ
 * EN (default): /author/{slug}/
 * VI:           /vi/tac-gia/{slug}/
 * ZH:           /zh/zuozhe/{slug}/
 */
add_action('init', 'proxy_add_author_lang_rewrite_rules');
function proxy_add_author_lang_rewrite_rules()
{
    // VI: /vi/tac-gia/{author-slug}/
    add_rewrite_rule(
        '^vi/tac-gia/([^/]+)/?$',
        'index.php?author_name=$matches[1]&lang=vi',
        'top'
    );

    // VI: /vi/tac-gia/{author-slug}/page/{n}/
    add_rewrite_rule(
        '^vi/tac-gia/([^/]+)/page/([0-9]+)/?$',
        'index.php?author_name=$matches[1]&paged=$matches[2]&lang=vi',
        'top'
    );

    // ZH: /zh/zuozhe/{author-slug}/
    add_rewrite_rule(
        '^zh/zuozhe/([^/]+)/?$',
        'index.php?author_name=$matches[1]&lang=zh',
        'top'
    );

    // ZH: /zh/zuozhe/{author-slug}/page/{n}/
    add_rewrite_rule(
        '^zh/zuozhe/([^/]+)/page/([0-9]+)/?$',
        'index.php?author_name=$matches[1]&paged=$matches[2]&lang=zh',
        'top'
    );
}

add_action('init', 'proxy_add_category_post_rewrite_rules');
function proxy_add_category_post_rewrite_rules()
{
    // Các slug cần loại trừ khỏi rule 2-segment để tránh conflict
    $excluded = implode('|', array(
        'author',
        'page',
        'category',
        'tag',
        'search',
        'wp-admin',
        'wp-content',
        'wp-json',
        'feed',
        'en',
        'vi',
        'zh',
    ));

    // Rule cho URL CÓ language prefix: /en/category-slug/post-slug/
    add_rewrite_rule(
        '^([a-z]{2})/([^/]+)/([^/]+)/?$',
        'index.php?name=$matches[3]&lang=$matches[1]',
        'top'
    );

    // Rule cho URL KHÔNG CÓ language prefix (ngôn ngữ mặc định): /category-slug/post-slug/
    add_rewrite_rule(
        '^(?!' . $excluded . ')([^/]+)/([^/]+)/?$',
        'index.php?name=$matches[2]',
        'top'
    );
}

/**
 * 301 Redirect: Author URL cũ → URL mới đúng theo ngôn ngữ
 *
 * Các trường hợp redirect:
 *   /author/{slug}/           (khi Polylang đang là vi/zh)  → /vi/tac-gia/{slug}/  hoặc /zh/zuozhe/{slug}/
 *   /vi/author/{slug}/                                       → /vi/tac-gia/{slug}/
 *   /zh/author/{slug}/                                       → /zh/zuozhe/{slug}/
 *   /vi/author/{slug}/page/{n}/                             → /vi/tac-gia/{slug}/page/{n}/
 *   /zh/author/{slug}/page/{n}/                             → /zh/zuozhe/{slug}/page/{n}/
 */
add_action('template_redirect', 'proxy_redirect_old_author_url', 1);
function proxy_redirect_old_author_url()
{
    $author_base_slugs = array(
        'en' => 'author',
        'vi' => 'tac-gia',
        'zh' => 'zuozhe',
    );

    $default_lang = function_exists('pll_default_language') ? pll_default_language() : 'en';

    // Lấy request path (bỏ home path nếu WordPress cài trong subdirectory)
    $home_path   = rtrim(parse_url(home_url(), PHP_URL_PATH), '/');
    $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path        = '/' . ltrim(substr($request_uri, strlen($home_path)), '/');

    // Tách thành các phần
    // Possible patterns:
    //   /author/{slug}/
    //   /author/{slug}/page/{n}/
    //   /{lang}/author/{slug}/
    //   /{lang}/author/{slug}/page/{n}/
    $lang_slugs = array_keys($author_base_slugs); // ['en','vi','zh']

    $matched_lang      = null;
    $matched_author    = null;
    $matched_paged     = null;
    $needs_redirect    = false;

    // Pattern 1: /{lang}/author/{slug}[/page/{n}]/
    // → lang prefix có trong URL, base slug là 'author' (dù đúng ngôn ngữ hay sai)
    if (preg_match('#^/(' . implode('|', $lang_slugs) . ')/author/([^/]+)(?:/page/(\d+))?/?$#', $path, $m)) {
        $url_lang   = $m[1];
        $author_slug = $m[2];
        $paged       = isset($m[3]) ? (int) $m[3] : 1;

        // Nếu lang trong URL không phải default thì đây là URL sai, cần redirect
        // VD: /vi/author/alex-lee/ → /vi/tac-gia/alex-lee/
        if ($url_lang !== $default_lang) {
            $correct_base = isset($author_base_slugs[$url_lang]) ? $author_base_slugs[$url_lang] : 'author';
            if ($correct_base !== 'author') { // chỉ redirect nếu base slug khác 'author'
                $matched_lang   = $url_lang;
                $matched_author = $author_slug;
                $matched_paged  = $paged;
                $needs_redirect = true;
            }
        }
    }

    // Pattern 2: /author/{slug}[/page/{n}]/ (không có lang prefix trong URL)
    // → chỉ redirect nếu Polylang đang active và ngôn ngữ hiện tại KHÔNG phải default
    if (!$needs_redirect && preg_match('#^/author/([^/]+)(?:/page/(\d+))?/?$#', $path, $m)) {
        $author_slug = $m[1];
        $paged       = isset($m[2]) ? (int) $m[2] : 1;

        if (function_exists('pll_current_language')) {
            $current_lang = pll_current_language();
            if ($current_lang && $current_lang !== $default_lang) {
                $matched_lang   = $current_lang;
                $matched_author = $author_slug;
                $matched_paged  = $paged;
                $needs_redirect = true;
            }
        }
    }

    if (!$needs_redirect || !$matched_author) {
        return;
    }

    // Verify author tồn tại trước khi redirect (tránh redirect loop cho slug không hợp lệ)
    $author_data = get_user_by('slug', $matched_author);
    if (!$author_data) {
        return;
    }

    $correct_base = isset($author_base_slugs[$matched_lang]) ? $author_base_slugs[$matched_lang] : 'author';

    if ($matched_lang === $default_lang) {
        $redirect_url = home_url('/' . $correct_base . '/' . $matched_author . '/');
    } else {
        $redirect_url = home_url('/' . $matched_lang . '/' . $correct_base . '/' . $matched_author . '/');
    }

    if ($matched_paged > 1) {
        $redirect_url = rtrim($redirect_url, '/') . '/page/' . $matched_paged . '/';
    }

    wp_redirect($redirect_url, 301);
    exit;
}

/*
 * 3. 301 Redirect: URL cũ (không có category) → URL mới (có category slug)
 */
add_action('template_redirect', 'proxy_redirect_old_post_url', 1);
function proxy_redirect_old_post_url()
{
    if (!is_single()) {
        return;
    }

    global $post;
    if (!$post) {
        return;
    }

    $post_slug = $post->post_name;
    $categories = get_the_category($post->ID);
    if (empty($categories)) {
        return;
    }
    $cat_slug = $categories[0]->slug;

    // Lấy REQUEST_URI không có query string và trailing slash
    $current_path = rtrim(strtok($_SERVER['REQUEST_URI'], '?'), '/');

    // Lấy home path
    $home_path = rtrim(parse_url(home_url(), PHP_URL_PATH), '/');

    // Lấy language prefix
    $lang_prefix = '';
    if (function_exists('pll_current_language') && function_exists('pll_default_language')) {
        $lang = pll_current_language();
        if ($lang && $lang !== pll_default_language()) {
            $lang_prefix = '/' . $lang;
        }
    }

    $correct_path = $home_path . $lang_prefix . '/' . $cat_slug . '/' . $post_slug;

    // DEBUG (tạm thời, xóa sau khi fix xong)
    // error_log("current_path: $current_path | correct_path: $correct_path");

    if ($current_path === $correct_path) {
        return; // Đã đúng, không redirect
    }

    // Kiểm tra thêm: nếu current_path đã chứa đúng /{cat_slug}/{post_slug} ở cuối → không redirect
    $expected_suffix = '/' . $cat_slug . '/' . $post_slug;
    if (substr($current_path, -strlen($expected_suffix)) === $expected_suffix) {
        return;
    }

    // Redirect về URL đúng
    $redirect_url = home_url($lang_prefix . '/' . $cat_slug . '/' . $post_slug . '/');
    wp_redirect($redirect_url, 301);
    exit;
}

// OG Description theo ngôn ngữ cho Homepage
add_filter('rank_math/frontend/og_description', function($desc) {
    if (!function_exists('pll_current_language')) return $desc;
    
    $lang = pll_current_language();
    
    // Homepage
    if (is_home() || is_front_page()) {
        if ($lang === 'vi') return 'Mô tả trang chủ tiếng Việt của bạn';
        if ($lang === 'en') return 'Learn proxy basics, residential and datacenter IP differences...';
        if ($lang === 'zh') return '中文首页描述';
    }
    
    // Author page
    if (is_author()) {
        if ($lang === 'vi') return 'Mô tả trang tác giả tiếng Việt';
        if ($lang === 'en') return 'Author page description in English';
        if ($lang === 'zh') return '中文作者描述';
    }
    
    return $desc; // Các trang khác giữ nguyên
});

// Meta description cũng theo ngôn ngữ
add_filter('rank_math/frontend/description', function($desc) {
    if (!function_exists('pll_current_language')) return $desc;
    
    $lang = pll_current_language();
    
    if (is_home() || is_front_page()) {
        if ($lang === 'vi') return 'Khám phá kiến thức proxy, so sánh residential và datacenter IP, chiến lược web scraping và ứng dụng thực tế. Cập nhật hướng dẫn, công cụ và kinh nghiệm thu thập dữ liệu từ Blog 9Proxy';
        if ($lang === 'en') return 'Learn proxy basics, residential and datacenter IP differences, web scraping strategies, and real-world use cases. Stay updated with proxy tools, automation tips, and data collection insights from Blog 9Proxy.';
        if ($lang === 'zh') return '了解代理基础、住宅IP与数据中心IP区别、爬虫策略及实际应用. 获取代理工具、自动化技巧和数据采集指南，提升数据获取效率.';
    }
    
    return $desc;
});

/**
 * Thêm field "Logo URL" vào Customizer
 */
function custom_logo_url_customizer($wp_customize)
{
    // Thêm setting
    $wp_customize->add_setting('custom_logo_redirect_url', array(
        'default'           => home_url('/'),
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));

    // Thêm control (field nhập liệu) vào section Site Identity
    $wp_customize->add_control('custom_logo_redirect_url', array(
        'label'       => __('Logo Redirect URL', 'your-theme'),
        'description' => __('Nhập URL mà logo sẽ redirect khi click vào. Mặc định là trang chủ.', 'your-theme'),
        'section'     => 'title_tagline', // Section "Site Identity"
        'type'        => 'url',
        'priority'    => 8, // Hiển thị ngay sau Logo
    ));
}
add_action('customize_register', 'custom_logo_url_customizer');

function custom_logo_override_url($html)
{
    $logo_url = get_theme_mod('custom_logo_redirect_url', '');

    if (! empty($logo_url)) {
        // Thay thế href trong thẻ <a> do the_custom_logo() tạo ra
        $html = preg_replace(
            '/href=["\'][^"\']*["\']/',
            'href="' . esc_url($logo_url) . '"',
            $html,
            1
        );
    }

    return $html;
}
add_filter('get_custom_logo', 'custom_logo_override_url');





if (!function_exists('pn_api_excerpt')) {
    function pn_api_excerpt(int $post_id, int $length = 180): string {
        $post = get_post($post_id);

        if (!$post) {
            return '';
        }

        $excerpt = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags($post->post_content);
        $excerpt = html_entity_decode($excerpt, ENT_QUOTES, 'UTF-8');
        $excerpt = trim(preg_replace('/\s+/', ' ', $excerpt));

        if (mb_strlen($excerpt) > $length) {
            $excerpt = mb_substr($excerpt, 0, $length) . '...';
        }

        return $excerpt;
    }
}

if (!function_exists('pn_api_resolve_language')) {
    function pn_api_resolve_language(WP_REST_Request $request) {
        if (!function_exists('pll_languages_list')) {
            return '';
        }

        $language_input = $request->get_param('lang');
        $requested_language = is_scalar($language_input) ? sanitize_key((string) $language_input) : '';
        $available_languages = (array) pll_languages_list(['fields' => 'slug']);

        if ('' === $requested_language) {
            $default_language = function_exists('pll_default_language') ? pll_default_language() : '';
            return in_array($default_language, $available_languages, true)
                ? $default_language
                : (string) reset($available_languages);
        }

        if (!in_array($requested_language, $available_languages, true)) {
            return new WP_Error('invalid_language', 'Unsupported language.', ['status' => 400]);
        }

        return $requested_language;
    }
}

if (!function_exists('pn_categories_api_endpoint')) {
    function pn_categories_api_endpoint(WP_REST_Request $request) {
        $language = pn_api_resolve_language($request);
        if (is_wp_error($language)) {
            return $language;
        }

        $category_args = [
            'taxonomy'   => 'category',
            'hide_empty' => true,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ];
        if ($language) {
            $category_args['lang'] = $language;
        }

        $terms = get_categories($category_args);

        $items = array_map(static function(WP_Term $term): array {
            return [
                'name'  => $term->name,
                'slug'  => $term->slug,
                'count' => (int) $term->count,
                'url'   => get_category_link($term->term_id),
            ];
        }, $terms);

        return new WP_REST_Response([
            'success' => true,
            'count'   => count($items),
            'items'   => $items,
        ]);
    }
}

if (!function_exists('pn_posts_api_item')) {
    function pn_posts_api_item(int $post_id): array {
        $categories = get_the_category($post_id);
        $category_data = [];

        foreach ($categories as $cat) {
            $category_data[] = [
                'name' => $cat->name,
                'slug' => $cat->slug,
                'url'  => get_category_link($cat->term_id),
            ];
        }

        return [
            'slug'               => get_post_field('post_name', $post_id),
            'permalink'          => get_permalink($post_id),
            'title'              => get_the_title($post_id),
            'desc'               => pn_api_excerpt($post_id, 180),
            'create_date'        => get_post_time('c', true, $post_id),
            'thumbnail_image'    => get_the_post_thumbnail_url($post_id, 'large') ?: '',
            'is_featured_source' => get_post_meta($post_id, 'featured_post', true) === '1',
            'category'           => $category_data,
        ];
    }
}

if (!function_exists('pn_get_home_featured_posts')) {
    function pn_get_home_featured_posts(int $limit = 5, ?string $language = null): array {
        return proxy_get_home_featured_posts(max(1, $limit), $language);
    }
}

if (!function_exists('pn_posts_api_endpoint')) {
    function pn_posts_api_endpoint(WP_REST_Request $request) {
        $language = pn_api_resolve_language($request);
        if (is_wp_error($language)) {
            return $language;
        }

        $per_page = (int) $request->get_param('per_page');
        $per_page = max(1, min(20, $per_page ?: 10));

        $featured = rest_sanitize_boolean($request->get_param('featured'));
        $category = sanitize_title((string) $request->get_param('category'));
        $categories = array_filter(array_map('sanitize_title', array_map('trim', explode(',', (string) $request->get_param('categories')))));

        if ($category !== '') {
            $categories[] = $category;
        }

        $categories = array_values(array_unique(array_filter($categories)));

        if ($featured) {
            $posts = pn_get_home_featured_posts($per_page, $language ?: null);
        } else {
            $query_args = [
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'numberposts'         => $per_page,
                'orderby'             => 'date',
                'order'               => 'DESC',
                'ignore_sticky_posts' => true,
            ];

            if ($language) {
                $query_args['lang'] = $language;
            }

            if (!empty($categories)) {
                $query_args['category_name'] = implode(',', $categories);
            }

            $posts = get_posts($query_args);
        }

        $items = array_map(static function($post): array {
            return pn_posts_api_item((int) $post->ID);
        }, $posts);

        return new WP_REST_Response([
            'success' => true,
            'count'   => count($items),
            'items'   => $items,
        ]);
    }
}

add_action('rest_api_init', function(): void {
    register_rest_route('proxynet/v1', '/categories', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'pn_categories_api_endpoint',
        'permission_callback' => '__return_true',
        'args'                => [
            'lang' => [
                'required'          => false,
                'sanitize_callback' => 'sanitize_key',
            ],
        ],
    ]);

    register_rest_route('proxynet/v1', '/posts', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'pn_posts_api_endpoint',
        'permission_callback' => '__return_true',
        'args'                => [
            'per_page' => [
                'required'          => false,
                'sanitize_callback' => 'absint',
            ],
            'featured' => [
                'required'          => false,
                'sanitize_callback' => 'rest_sanitize_boolean',
            ],
            'category' => [
                'required'          => false,
                'sanitize_callback' => 'sanitize_title',
            ],
            'categories' => [
                'required'          => false,
                'sanitize_callback' => static function($value): string {
                    return implode(',', array_filter(array_map('sanitize_title', array_map('trim', explode(',', (string) $value)))));
                },
            ],
            'lang' => [
                'required'          => false,
                'sanitize_callback' => 'sanitize_key',
            ],
        ],
    ]);
});
