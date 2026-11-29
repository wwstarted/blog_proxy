<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php wp_head(); ?>
</head>

<body>
    <div class="wrapper">
        <header>
            <div class="container">
                <div class="header-content">
                    <div class="header-left">
                        <button class="mobile-menu-btn" onclick="openMobileMenu()">
                            <i class="fa-solid fa-bars"></i>
                        </button>

                        <?php
                        // Lấy URL tùy chỉnh, fallback về home_url nếu chưa set
                        $logo_url = get_theme_mod('custom_logo_redirect_url', home_url('/'));
                        ?>

                        <?php the_custom_logo(); ?>
                    </div>

                    <div class="header-center">
                        <nav class="main-nav">
                            <ul class="main-menu">
                                <!-- Tin tức Menu -->
                                <li class="has-mega-menu">
                                    <a href="<?php echo esc_url(home_url('/')) ?>">
                                        <?php pll_e('Tin tức'); ?>
                                    </a>
                                </li>

                                <!-- Sản phẩm Menu -->
                                <li class="has-mega-menu">
                                    <a>
                                        <?php pll_e('Sản phẩm'); ?>
                                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                                    </a>
                                    <div class="mega-menu">
                                        <div class="mega-menu-content">
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('PROXY DÂN CƯ'); ?></div>
                                                <div class="menu-items">
                                                    <a href="<?php echo proxy_get_header_destination('url-product-header-one-lang'); ?>" class="menu-item-header" rel="nofollow">
                                                        <div class="menu-icon ip-icon">
                                                            <img src="https://9proxy.com/images/icons/residential-proxy-gb/basic-traffic-ip.svg" alt="IP Icon">
                                                        </div>
                                                        <div class="menu-item-content">
                                                            <div>
                                                                <?php pll_e('Proxy dân cư - IP'); ?>
                                                                <span class="badge"><?php pll_e('Ưu đãi 81%'); ?></span>
                                                            </div>
                                                            <p><?php pll_e('Phủ sóng 90+ khu vực với hơn 20 triệu IP dân cư thật - hỗ trợ định vị chính xác và kết nối ổn định toàn cầu.'); ?></p>
                                                        </div>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-product-header-two-lang'); ?>" class="menu-item-header" rel="nofollow">
                                                        <div class="menu-icon gb-icon">
                                                            <img src="https://9proxy.com/images/icons/residential-proxy-gb/basic-traffic.svg" alt="GB Icon">
                                                        </div>
                                                        <div class="menu-item-content">
                                                            <div>
                                                                <?php pll_e('Proxy dân cư - GB'); ?>
                                                                <span class="badge green"><?php pll_e('Ưu đãi 78%'); ?></span>
                                                            </div>
                                                            <p><?php pll_e('Mở rộng thu thập dữ liệu, duy trì tách biệt danh tính bằng mạng lưới đáng tin cậy.'); ?></p>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('CÁC CÔNG CỤ MIỄN PHÍ'); ?></div>
                                                <div class="menu-items">
                                                    <a href="<?php echo proxy_get_header_destination('url-product-header-three-lang'); ?>" class="menu-item-header" rel="nofollow">
                                                        <div class="menu-icon">
                                                            <img src="https://9proxy.com/images/common/fingerprinting.png" alt="Fingerprint Icon">
                                                        </div>
                                                        <div class="menu-item-content">
                                                            <div><?php pll_e('Kiểm tra nhận diện trình duyệt'); ?></div>
                                                            <p><?php pll_e('Kiểm tra dấu vân tay kỹ thuật số của bạn bằng công cụ kiểm tra từ 9Proxy - hiểu rõ cách trình duyệt của bạn được nhận diện, bảo vệ quyền riêng tư và tránh bị theo dõi trực tuyến.'); ?></p>
                                                        </div>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-product-header-four-lang'); ?>" class="menu-item-header" rel="nofollow">
                                                        <div class="menu-icon">
                                                            <img src="https://9proxy.com/images/common/web-proxy.png" alt="Web Proxy Icon">
                                                        </div>
                                                        <div class="menu-item-content">
                                                            <div>
                                                                <?php pll_e('Web Proxy'); ?>
                                                                <span class="badge purple"><?php pll_e('Sắp ra mắt'); ?></span>
                                                            </div>
                                                            <p><?php pll_e('Truy cập bảo mật, ổn định và không giới hạn – nền tảng proxy giúp bạn tự do kết nối thế giới theo cách của riêng mình.'); ?></p>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <!-- Bản giá Menu -->
                                <li class="has-mega-menu">
                                    <a>
                                        <?php pll_e('Bản giá'); ?>
                                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                                    </a>
                                    <div class="mega-menu pricing-menu">
                                        <div class="mega-menu-content">

                                            <!-- Box 1: IP-Based (Top Left) -->
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('THANH TOÁN THEO IP'); ?></div>
                                                <a href="<?php echo proxy_get_header_destination('url-ban-gia-one-header'); ?>" class="pricing-card" rel="nofollow">
                                                    <div class="pricing-info">
                                                        <div class="pricing-icon ip-icon">
                                                            <img src="https://9proxy.com/images/icons/residential-proxy-gb/basic-traffic-ip.svg" alt="IP Icon">
                                                        </div>
                                                        <div class="pricing-details">
                                                            <div><?php pll_e('Proxy dân cư - IP'); ?></div>
                                                            <p><?php pll_e('Phủ sóng 90+ khu vực với hơn 20 triệu IP dân cư thật - hỗ trợ định vị chính xác và kết nối ổn định toàn cầu.'); ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="pricing-right">
                                                        <span class="pricing-label"><?php pll_e('BẮT ĐẦU TỪ'); ?></span>
                                                        <div class="pricing-price">
                                                            <span class="pricing-amount">$0.015</span>
                                                            <span class="pricing-unit">/ IP</span>
                                                        </div>
                                                        <span class="pricing-badge blue"><?php pll_e('Giảm 81% + Tặng 500 IP'); ?></span>
                                                    </div>
                                                </a>
                                            </div>

                                            <!-- Box 2: GB-Based (Top Right) -->
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('THANH TOÁN THEO GB'); ?></div>
                                                <a href="<?php echo proxy_get_header_destination('url-ban-gia-two-header'); ?>" class="pricing-card" rel="nofollow">
                                                    <div class="pricing-info">
                                                        <div class="pricing-icon gb-icon">
                                                            <img src="https://9proxy.com/images/icons/residential-proxy-gb/basic-traffic.svg" alt="GB Icon">
                                                        </div>
                                                        <div class="pricing-details">
                                                            <div><?php pll_e('Proxy dân cư - GB'); ?></div>
                                                            <p><?php pll_e('Mở rộng thu thập dữ liệu, duy trì tách biệt danh tính bằng mạng lưới đáng tin cậy.'); ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="pricing-right">
                                                        <span class="pricing-label"><?php pll_e('BẮT ĐẦU TỪ'); ?></span>
                                                        <div class="pricing-price">
                                                            <span class="pricing-amount">$0.68</span>
                                                            <span class="pricing-unit">/ GB</span>
                                                        </div>
                                                        <span class="pricing-badge green"><?php pll_e('Giảm 78% + Tặng 5GB'); ?></span>
                                                    </div>
                                                </a>
                                            </div>

                                            <!-- Box 3: Bundle (Bottom Left) -->
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('GÓI COMBO'); ?></div>
                                                <a href="<?php echo proxy_get_header_destination('url-ban-gia-three-header'); ?>" class="pricing-card" rel="nofollow">
                                                    <div class="pricing-info">
                                                        <div class="pricing-icon bundle-icon">
                                                            <i class="fa-solid fa-box"></i>
                                                        </div>
                                                        <div class="pricing-details">
                                                            <div><?php pll_e('Gói IP+GB'); ?></div>
                                                            <p><?php pll_e('Giải pháp proxy linh hoạt phù hợp theo từng nhu cầu sử dụng. Bạn có thể chọn nhiều gói dung lượng khác nhau với mức giá cạnh tranh và hiệu suất ổn định.'); ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="pricing-right">
                                                        <span class="pricing-label"><?php pll_e('BẮT ĐẦU TỪ'); ?></span>
                                                        <div class="pricing-price">
                                                            <span class="pricing-amount">$25.00</span>
                                                            <span class="pricing-unit">/ Combo</span>
                                                        </div>
                                                        <span class="pricing-badge blue"><?php pll_e('Ưu đãi 30%'); ?></span>
                                                    </div>
                                                </a>
                                            </div>

                                            <!-- Box 4: Datacenter (Bottom Right) -->
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('THANH TOÁN THEO GB'); ?></div>
                                                <a href="<?php echo proxy_get_header_destination('url-ban-gia-four-header'); ?>" class="pricing-card coming-soon" rel="nofollow">
                                                    <div class="pricing-info">
                                                        <div class="pricing-icon datacenter-icon">
                                                            <i class="fa-solid fa-server"></i>
                                                        </div>
                                                        <div class="pricing-details">
                                                            <div><?php pll_e('Datacenter Proxies'); ?></div>
                                                            <p><?php pll_e('Truy cập không giới hạn hơn 50.000+ proxy data center cao cấp với phiên hoạt động ổn định, duy trì lâu dài.'); ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="pricing-right">
                                                        <span class="pricing-badge purple"><?php pll_e('Sắp ra mắt'); ?></span>
                                                    </div>
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </li>

                                <!-- Tài liệu & Hỗ trợ Menu -->
                                <li class="has-mega-menu">
                                    <a>
                                        <?php pll_e('Tài liệu & Hỗ trợ'); ?>
                                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                                    </a>
                                    <div class="mega-menu">
                                        <div class="mega-menu-content">
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('HƯỚNG DẪN SỬ DỤNG NHANH'); ?></div>
                                                <div class="menu-items vertical">
                                                    <a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-1'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-rocket"></i>
                                                        <span><?php pll_e('Bắt đầu'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-2'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-book"></i>
                                                        <span><?php pll_e('Hướng dẫn người dùng'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-3'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-code"></i>
                                                        <span><?php pll_e('Tài liệu API'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-4'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-puzzle-piece"></i>
                                                        <span><?php pll_e('Tích hợp'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-5'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-credit-card"></i>
                                                        <span><?php pll_e('Quản lý thanh toán'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-6'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-wrench"></i>
                                                        <span><?php pll_e('Xử lý sự cố'); ?></span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="menu-section">
                                                <div class="menu-section-title"><?php pll_e('TÀI LIỆU & HỖ TRỢ'); ?></div>
                                                <div class="menu-items vertical">
                                                    <a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-1'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-circle-question"></i>
                                                        <span><?php pll_e('Câu hỏi thường gặp'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-2'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-code-branch"></i>
                                                        <span><?php pll_e('Lịch sử cập nhập'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-3'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-headset"></i>
                                                        <span><?php pll_e('Liên hệ'); ?></span>
                                                    </a>
                                                    <a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-4'); ?>" class="menu-item-simple" rel="nofollow">
                                                        <i class="fa-solid fa-handshake"></i>
                                                        <span><?php pll_e('Đối tác'); ?></span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <!-- Giải pháp Menu -->
                                <li class="has-mega-menu">
                                    <a>
                                        <?php pll_e('Giải pháp'); ?>
                                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                                    </a>
                                    <div class="mega-menu solutions-menu">
                                        <div class="mega-menu-content">

                                            <a href="<?php echo proxy_get_header_destination('url-giai-phap-1'); ?>" class="solution-card" rel="nofollow">
                                                <div class="solution-icon">
                                                    <i class="fa-solid fa-tag"></i>
                                                </div>
                                                <div class="solution-content">
                                                    <div><?php pll_e('Tổng hợp giá'); ?></div>
                                                    <p class="solution-content-description"><?php pll_e('Dễ dàng so sánh giá - săn ưu đãi tốt nhất chỉ trong vài bước'); ?></p>
                                                </div>
                                            </a>

                                            <a href="<?php echo proxy_get_header_destination('url-giai-phap-2'); ?>" class="solution-card" rel="nofollow">
                                                <div class="solution-icon">
                                                    <i class="fa-solid fa-chart-line"></i>
                                                </div>
                                                <div class="solution-content">
                                                    <div><?php pll_e('SERP & SEO'); ?></div>
                                                    <p class="solution-content-description"><?php pll_e('Tối ưu hiệu sức SEO để nâng thứ hạng tìm kiếm'); ?></p>
                                                </div>
                                            </a>

                                            <a href="<?php echo proxy_get_header_destination('url-giai-phap-3'); ?>" class="solution-card" rel="nofollow">
                                                <div class="solution-icon">
                                                    <i class="fa-solid fa-bullhorn"></i>
                                                </div>
                                                <div class="solution-content">
                                                    <div><?php pll_e('Digital Marketing'); ?></div>
                                                    <p class="solution-content-description"><?php pll_e('Tối ưu hóa việc quản lý hồ sơ Digital Marketing'); ?></p>
                                                </div>
                                            </a>

                                            <a href="<?php echo proxy_get_header_destination('url-giai-phap-4'); ?>" class="solution-card" rel="nofollow">
                                                <div class="solution-icon">
                                                    <i class="fa-solid fa-database"></i>
                                                </div>
                                                <div class="solution-content">
                                                    <div><?php pll_e('Tự động thu thập dữ liệu'); ?></div>
                                                    <p class="solution-content-description"><?php pll_e('Phân tích & thu thập dữ liệu từ web tối ưu'); ?></p>
                                                </div>
                                            </a>

                                            <a href="<?php echo proxy_get_header_destination('url-giai-phap-5'); ?>" class="solution-card" rel="nofollow">
                                                <div class="solution-icon">
                                                    <i class="fa-solid fa-tv"></i>
                                                </div>
                                                <div class="solution-content">
                                                    <div><?php pll_e('Ad Tech'); ?></div>
                                                    <p class="solution-content-description"><?php pll_e('Tối ưu hiệu quả chiến dịch với công nghệ hiện đại'); ?></p>
                                                </div>
                                            </a>

                                            <a href="<?php echo proxy_get_header_destination('url-giai-phap-6'); ?>" class="solution-card" rel="nofollow">
                                                <div class="solution-icon">
                                                    <i class="fa-solid fa-chart-pie"></i>
                                                </div>
                                                <div class="solution-content">
                                                    <div><?php pll_e('Nghiên cứu thị trường'); ?></div>
                                                    <p class="solution-content-description"><?php pll_e('Đưa ra dữ liệu phân tích chuyên sâu, nên tảng cho quyết định kinh doanh sáng suốt'); ?></p>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </li>

                                <!-- Tải xuống Menu -->
                                <li class="has-mega-menu">
                                    <a>
                                        <?php pll_e('Tải xuống'); ?>
                                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                                    </a>
                                    <div class="mega-menu download-menu">
                                        <div class="mega-menu-content">

                                            <!-- Linux Section -->
                                            <div class="download-section">
                                                <div class="download-title"><?php pll_e('CHO LINUX'); ?></div>

                                                <div class="download-card">
                                                    <div class="download-card-left">
                                                        <div class="download-icon">
                                                            <i class="fa-brands fa-linux"></i>
                                                        </div>
                                                        <div class="download-content">
                                                            <div><?php pll_e('Tải xuống cho Linux'); ?></div>
                                                            <p class="download-content-title">Debian</p>
                                                        </div>
                                                    </div>
                                                    <div class="download-card-right">
                                                        <div class="download-buttons">
                                                            <a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/linux/9proxy-linux-debian-i386.deb'); ?>" class="download-btn" rel="nofollow">
                                                                .deb i386
                                                                <i class="fa-solid fa-download"></i>
                                                            </a>
                                                            <a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/linux/9proxy-linux-debian-amd64.deb'); ?>" class="download-btn" rel="nofollow">
                                                                .deb amd64
                                                                <i class="fa-solid fa-download"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="download-card">
                                                    <div class="download-card-left">
                                                        <div class="download-icon">
                                                            <i class="fa-brands fa-linux"></i>
                                                        </div>
                                                        <div class="download-content">
                                                            <div><?php pll_e('Tải xuống cho Linux'); ?></div>
                                                            <p class="download-content-title">Redhat</p>
                                                        </div>
                                                    </div>
                                                    <div class="download-card-right">
                                                        <div class="download-buttons">
                                                            <a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/linux/9proxy-linux-redhat-i386.rpm'); ?>" class="download-btn" rel="nofollow">
                                                                .rpm i386
                                                                <i class="fa-solid fa-download"></i>
                                                            </a>
                                                            <a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/linux/9proxy-linux-redhat-amd64.rpm'); ?>" class="download-btn" rel="nofollow">
                                                                .rpm amd64
                                                                <i class="fa-solid fa-download"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- macOS Section -->
                                            <div class="download-section">
                                                <div class="download-title"><?php pll_e('CHO MACOS'); ?></div>

                                                <div class="download-card">
                                                    <div class="download-card-left">
                                                        <div class="download-icon">
                                                            <i class="fa-brands fa-apple"></i>
                                                        </div>
                                                        <div class="download-content">
                                                            <div><?php pll_e('Tải xuống cho MacOS'); ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="download-card-right">
                                                        <a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/macos/9proxy-macos.pkg'); ?>" class="download-btn-large" rel="nofollow">
                                                            <i class="fa-solid fa-download"></i>
                                                        </a>
                                                    </div>
                                                </div>

                                                <div class="download-title"><?php pll_e('CHO WINDOWS'); ?></div>

                                                <div class="download-card">
                                                    <div class="download-card-left">
                                                        <div class="download-icon">
                                                            <i class="fa-brands fa-windows"></i>
                                                        </div>
                                                        <div class="download-content">
                                                            <div><?php pll_e('Tải xuống cho Windows'); ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="download-card-right">
                                                        <a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/windows/9proxy-windows-installer.exe'); ?>" class="download-btn-large" rel="nofollow">
                                                            <i class="fa-solid fa-download"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <div class="header-right">
                        <div class="language-selector">
                            <button class="language-btn" onclick="toggleLanguageDropdown()" type="button" aria-expanded="false">
                                <?php
                                $langs_raw = pll_the_languages(['raw' => 1, 'hide_if_no_translation' => 0]);
                                $current_slug = pll_current_language('slug');
                                $current_lang = null;
                                foreach ($langs_raw as $l) {
                                    if ($l['slug'] === $current_slug) {
                                        $current_lang = $l;
                                        break;
                                    }
                                }
                                if (!$current_lang && !empty($langs_raw)) {
                                    $current_lang = reset($langs_raw);
                                }
                                ?>
                                <span class="flag-circle">
                                    <?php if (!empty($current_lang['flag'])): ?>
                                        <img src="<?php echo esc_url($current_lang['flag']); ?>" alt="<?php echo esc_attr($current_lang['name']); ?>">
                                    <?php endif; ?>
                                </span>
                                <i class="fa-solid fa-chevron-down"></i>
                            </button>

                            <div class="language-dropdown" role="menu" aria-hidden="true">
                                <?php if (!empty($langs_raw)) : ?>
                                    <?php
                                    $is_author = is_author();
                                    $author_slug = '';
                                    if ($is_author) {
                                        $author_id_val = get_query_var('author');
                                        $author_data = get_userdata($author_id_val);
                                        $author_slug = $author_data ? $author_data->user_nicename : '';
                                    }

                                    foreach ($langs_raw as $lang) :
                                        if ($is_author && $author_slug) {
                                            // Lấy home URL đúng của ngôn ngữ đó từ Polylang
                                            // pll_home_url() với slug sẽ trả về đúng (có hoặc không có prefix)
                                            $lang_home = function_exists('pll_home_url')
                                                ? rtrim(pll_home_url($lang['slug']), '/')
                                                : rtrim(home_url(), '/');

                                            // Với English default (không có /en/), pll_home_url trả về home_url()
                                            // Với vi/zh, trả về home_url/vi/ hoặc home_url/zh/
                                            // Nhưng pll_home_url() vẫn có thể trả về /en/ cho English
                                            // Nên ta dùng cách khác: so sánh với home_url gốc

                                            // Cách an toàn nhất: dùng get_home_url() của polylang
                                            // bằng cách switch language tạm thời
                                            // Map author base slug theo từng ngôn ngữ
                                            $author_page_slugs = array(
                                                'en' => 'author',
                                                'vi' => 'tac-gia',
                                                'zh' => 'zuozhe',
                                            );

                                            $target_lang = $lang['slug'];
                                            $author_base = isset($author_page_slugs[$target_lang])
                                                ? $author_page_slugs[$target_lang]
                                                : 'author';

                                            // Lấy default language để biết có cần prefix không
                                            $default_lang = function_exists('pll_default_language')
                                                ? pll_default_language('slug')
                                                : 'en';

                                            if ($target_lang === $default_lang) {
                                                $lang_url = home_url('/' . $author_base . '/' . $author_slug . '/');
                                            } else {
                                                $lang_url = home_url('/' . $target_lang . '/' . $author_base . '/' . $author_slug . '/');
                                            }
                                        } else {
                                            $lang_url = $lang['url'];
                                        }
                                        $is_active = ($lang['slug'] === $current_slug);
                                    ?>
                                        <a class="language-option <?php echo $is_active ? 'active' : ''; ?>" role="menuitem" href="<?php echo esc_url($lang_url); ?>">
                                            <span class="flag-circle">
                                                <img src="<?php echo esc_url($lang['flag']); ?>" alt="<?php echo esc_attr($lang['name']); ?>">
                                            </span>
                                            <span class="lang-name"><?php echo esc_html($lang['name']); ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MOBILE SIDEBAR -->
            <div id="mobileSidebar" class="mobile-sidebar">
                <div class="sidebar-header">
                    <div class="logo">
                        <?php
                        if (has_custom_logo()) {
                            the_custom_logo();
                        } else {
                            echo '<a href="' . home_url() . '">' . get_bloginfo('name') . '</a>';
                        }
                        ?>
                    </div>

                    <button class="close-sidebar" onclick="closeMobileMenu()">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Menu Items Clone -->
                <ul class="mobile-menu">
                    <li class="mobile-item"><a href="<?php echo esc_url(home_url('/')); ?>"><?php pll_e('Tin tức') ?></a></li>

                    <li class="mobile-item has-sub">
                        <button class="mobile-link">
                            <?php pll_e('Sản phẩm'); ?>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <ul class="mobile-submenu">
                            <div class="menu-section-title"><?php pll_e('PROXY DÂN CƯ'); ?></div>
                            <li><a href="<?php echo proxy_get_header_destination('url-product-header-one-lang'); ?>" rel="nofollow"><?php pll_e('Proxy dân cư - IP') ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-product-header-two-lang'); ?>" rel="nofollow"><?php pll_e('Proxy dân cư - GB') ?></a></li>
                            <div class="menu-section-title"><?php pll_e('CÁC CÔNG CỤ MIỄN PHÍ'); ?></div>
                            <li><a href="<?php echo proxy_get_header_destination('url-product-header-three-lang'); ?>" rel="nofollow"><?php pll_e('Kiểm tra nhận diện trình duyệt') ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-product-header-four-lang'); ?>" rel="nofollow"><?php pll_e('Web proxy') ?></a></li>
                        </ul>
                    </li>

                    <li class="mobile-item has-sub">
                        <button class="mobile-link">
                            <?php pll_e('Bản giá'); ?>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <ul class="mobile-submenu">
                            <li><a href="<?php echo proxy_get_header_destination('url-ban-gia-one-header'); ?>" rel="nofollow"><?php pll_e('Proxy dân cư - IP') ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-ban-gia-two-header'); ?>" rel="nofollow"><?php pll_e('Proxy dân cư - GB') ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-ban-gia-three-header'); ?>" rel="nofollow"><?php pll_e('Gói IP + BG') ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-ban-gia-four-header'); ?>" rel="nofollow"><?php pll_e('Datacenter Proxies') ?></a></li>
                        </ul>
                    </li>

                    <li class="mobile-item has-sub">
                        <button class="mobile-link">
                            <?php pll_e('Tài liệu & hỗ trợ'); ?>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <ul class="mobile-submenu">
                            <div class="menu-section-title"><?php pll_e('HƯỚNG DẪN SỬ DỤNG NHANH'); ?></div>
                            <li><a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-1'); ?>" rel="nofollow"><?php pll_e('Bắt đầu'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-2'); ?>" rel="nofollow"><?php pll_e('Hướng dẫn người dùng'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-3'); ?>" rel="nofollow"><?php pll_e('Tài liệu API'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-4'); ?>" rel="nofollow"><?php pll_e('Tích hợp'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-5'); ?>" rel="nofollow"><?php pll_e('Quản lý thanh toán'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-huong-dan-su-dung-6'); ?>" rel="nofollow"><?php pll_e('Xử lý sự cố'); ?></a></li>
                        </ul>
                        <ul class="mobile-submenu">
                            <div class="menu-section-title"><?php pll_e('TÀI LIỆU & HỖ TRỢ'); ?></div>
                            <li><a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-1'); ?>" rel="nofollow"><?php pll_e('Câu hỏi thường gặp'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-2'); ?>" rel="nofollow"><?php pll_e('Lịch sử cập nhập'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-3'); ?>" rel="nofollow"><?php pll_e('Liên hệ'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-tai-lieu-ho-tro-4'); ?>" rel="nofollow"><?php pll_e('Đối tác'); ?></a></li>
                        </ul>
                    </li>

                    <li class="mobile-item has-sub">
                        <button class="mobile-link">
                            <?php pll_e('Giải pháp'); ?>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <ul class="mobile-submenu">
                            <li><a href="<?php echo proxy_get_header_destination('url-giai-phap-1'); ?>" rel="nofollow"><?php pll_e('Tổng hợp giá'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-giai-phap-2'); ?>" rel="nofollow"><?php pll_e('SERP & SEO'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-giai-phap-3'); ?>" rel="nofollow"><?php pll_e('Digital Marketing'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-giai-phap-4'); ?>" rel="nofollow"><?php pll_e('Tự động thu thập dữ liêu'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-giai-phap-5'); ?>" rel="nofollow"><?php pll_e('AD Tech'); ?></a></li>
                            <li><a href="<?php echo proxy_get_header_destination('url-giai-phap-6'); ?>" rel="nofollow"><?php pll_e('Nghiên cứu thị trường'); ?></a></li>
                        </ul>
                    </li>

                    <li class="mobile-item has-sub">
                        <button class="mobile-link">
                            <?php pll_e('Tải xuống'); ?>
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <ul class="mobile-submenu">
                            <li><a><?php pll_e('Tải xuống cho Linux'); ?></a></li>
                            <li><a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/windows/9proxy-windows-installer.exe'); ?>" rel="nofollow"><?php pll_e('Tải xuống cho Windows'); ?></a></li>
                            <li><a href="<?php pll_e('https://static.9proxy-cdn.net/download/latest/macos/9proxy-macos.pkg'); ?>" rel="nofollow"><?php pll_e('Tải xuống cho MacOS'); ?></a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </header>
