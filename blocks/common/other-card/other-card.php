<?php
if (!function_exists('render_card')) {
    /**
     * Render a reusable page banner
     *
     * @param array|null $image  WP image array (from ACF or wp_get_attachment_image_src)
     * @param string     $title  Banner title text
     */
    function render_card($product_item)
    {
?>
        <div class="p-[20px] xl:p-[40px] basis-[calc(50%-10px)] border border-light-grey ">
            <div class="flex justify-center items-center gap-[24px] ">
                <?php if (!empty($product_item['image'])) : ?>
                    <img class="h-[30px] w-[30px] object-cover" src="<?= esc_url($product_item['image']['url']) ?>" alt="<?= esc_attr($product_item['image']['alt']) ?>" />
                <?php endif; ?>
                <div class="flex flex-col gap-[8px] flex-1">
                    <div class="text-black font-noto sub-heading2 font-semibold leading-[30px]"><?= esc_html($product_item['title']) ?></div>
                    <p class="text-body-text leading-[30px] text-body-lg font-lato font-normal"><?= esc_html($product_item['description']) ?></p>
                </div>
            </div>
        </div>

<?php
    }
}
