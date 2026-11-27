<footer>
    <div class="container">
        <div class="top-footer">
            <!-- Cột 1: CÔNG TY -->
            <div class="footer-column">
                <div class="footer-title"><?php pll_e('CÔNG TY') ?></div>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer_company',
                    'container'      => false,
                    'menu_class'     => 'footer-links',
                ));
                ?>
            </div>

            <!-- Cột 2: SẢN PHẨM -->
            <div class="footer-column">
                <div class="footer-title"><?php pll_e('SẢN PHẨM') ?></div>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer_product',
                    'container'      => false,
                    'menu_class'     => 'footer-links',
                ));
                ?>
                <div class="footer-title"><?php pll_e('CÔNG CỤ MIỄN PHÍ') ?></div>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer_tool',
                    'container'      => false,
                    'menu_class'     => 'footer-links',
                ));
                ?>
            </div>

            <!-- Cột 3: CHÍNH SÁCH -->
            <div class="footer-column">
                <div class="footer-title"><?php pll_e('CHÍNH SÁCH') ?></div>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer_policy',
                    'container'      => false,
                    'menu_class'     => 'footer-links',
                ));
                ?>
            </div>

            <!-- Cột 4: DANH MỤC -->
            <div class="footer-column">
                <div class="footer-title"><?php pll_e('DANH MỤC'); ?></div>
                <ul class="footer-links">
                    <?php
                    // Lấy ngôn ngữ hiện tại
                    $current_lang = pll_current_language();

                    // Lấy categories cha theo ngôn ngữ hiện tại
                    $args = array(
                        'taxonomy'   => 'category',
                        'hide_empty' => false,
                        'parent'     => 0, // chỉ lấy category cha
                        'lang'       => $current_lang, // Polylang filter
                    );

                    $categories = get_terms($args);

                    if (!empty($categories) && !is_wp_error($categories)) :
                        foreach ($categories as $cat) :
                            $link = get_category_link($cat->term_id);
                    ?>
                            <li>
                                <a href="<?php echo esc_url($link); ?>">
                                    <?php echo esc_html($cat->name); ?>
                                </a>
                            </li>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </ul>
            </div>

            <!-- Cột 5: KẾT NỐI -->
            <div class="footer-column">
                <div class="footer-title"><?php pll_e('KẾT NỐI VỚI 9PROXY') ?></div>
                <div class="footer-social-links">
                    <a href="https://www.facebook.com/9Proxy" class="footer-social-icon" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.tiktok.com/@9proxy.official" class="footer-social-icon" aria-label="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="https://t.me/The9Proxy" class="footer-social-icon" aria-label="Telegram">
                        <i class="fab fa-telegram-plane"></i>
                    </a>
                    <a href="https://www.youtube.com/@9Proxy" class="footer-social-icon" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="bottom-footer">
            <p class="footer-support">
                <?php pll_e('Bạn cần hỗ trợ? Đội ngũ hỗ trợ của chúng tôi luôn sẵn sàng -') ?>
                <a href="mailto:support@9proxy.com"><?php pll_e('support@9proxy.com') ?></a>
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</div>
</body>

</html>