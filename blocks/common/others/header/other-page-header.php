<?php
if (!function_exists('render_page_header')) {
    /**
     * Render a reusable page banner
     *
     * @param array|null $image  WP image array (from ACF or wp_get_attachment_image_src)
     * @param string     $title  Banner title text
     */
    function render_page_header($heading = '', $subHeading = '', $heading2 = '')
    {
?>
        <div class="heading5  w-full text-start px-[14px] xl:px-[24px] py-[10px] lg:py-[16px] font-semibold text-dark-blue font-noto bg-light-grey"><?= $heading ?></div>
        <div class="px-[14px] xl:px-[24px] flex flex-col gap-[24px] w-full">
            <p class="mb-2 md:mb-4 xl:mb-9 text-body-lg font-normal leading-[30px] text-body-text px-[0px]"><?= $subHeading ?></p>
        </div>

        <div class=" w-full text-start bg-light-grey font-noto heading5 px-[14px] xl:px-[24px] py-[10px] xl:py-[16px] font-semibold ">
            <?= $heading2 ?>
        </div>
<?php
    }
}
