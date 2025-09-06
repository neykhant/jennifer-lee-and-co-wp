<?php
if (!function_exists('render_page_banner')) {
    /**
     * Render a reusable page banner
     *
     * @param array|null $image  WP image array (from ACF or wp_get_attachment_image_src)
     * @param string     $title  Banner title text
     */
    function render_page_banner($image = null, $title = '') {
        ?>
        <div class="bg-gradient-to-r from-black/70 to-black/90 w-full min-h-[400px] relative flex justify-center">
            <?php if (!empty($image)) : ?>
                <img class="absolute inset-0 h-full w-full object-cover"
                     src="<?= esc_url($image['url']) ?>"
                     alt="<?= esc_attr($image['alt'] ?? '') ?>" />
            <?php endif; ?>

            <!-- Gradient overlay -->
            <div class="absolute inset-0"
                 style="background:
                     radial-gradient(50% 50% at 50% 50%, rgba(11, 19, 24, 0.20) 0%, rgba(11, 19, 24, 0.12) 100%),
                     radial-gradient(50% 50% at 50% 50%, rgba(11, 19, 24, 0.60) 0%, rgba(11, 19, 24, 0.30) 100%);">
            </div>

            <!-- Content -->
            <div class="relative flex flex-col justify-center items-center z-10 text-center">
                <?php if (!empty($title)) : ?>
                    <h2 class="heading1 font-bold text-white font-noto">
                        <?= esc_html($title) ?>
                    </h2>
                    <div class="bg-brown-1 w-[90px] h-[4px] my-10 rounded-lg"></div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
