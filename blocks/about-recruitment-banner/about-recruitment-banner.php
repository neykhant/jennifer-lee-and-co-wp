<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$floatingImageBtn = !empty(get_field('floating_btn_image')) ? get_field('floating_btn_image') : 'Your text here...';
$floatingImageTex = !empty(get_field('floating_btn_text')) ? get_field('floating_btn_text') : 'Your text here...';
$floatingImagePhone = !empty(get_field('floating_btn_phone_no')) ? get_field('floating_btn_phone_no') : 'Your text here...';

?>


<div block-name="about-recruitment-banner">
    <!-- <div class="bg-gradient-to-r from-black/70 to-black/70 w-full h-full min-h-[400px] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute h-full w-full object-center object-cover mix-blend-overlay opacity-90 " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[6px] my-10"></div>
        </div>
    </div> -->
    <?php include get_template_directory() . '/blocks/common/others/banner/other-page-banner.php';
    render_page_banner($image, $title);
    ?>

    <!-- <div
        class=" fixed bottom-5  right-5 h-[72px] w-[279px] justify-around flex  gap-[10px] items-center bg-dark-green z-50 text-white px-[10px] py-[12px] rounded-[8px] shadow-lg cursor-pointer hover:bg-green hover:text-medium transition bg-[#25D366] ">
        <?php if ($floatingImageBtn) : ?>
            <img class=" h-[40px] w-[40px] object-cover  bg-[#25D366] " src="<?= $floatingImageBtn['url'] ?>" alt="<?= $floatingImageBtn['alt'] ?>" />
        <?php endif; ?>
        <div class="flex flex-col text-body-lg font-lato justify-start  align-baseline">
            <span><?= $floatingImageTex ?></span>
            <span><?= $floatingImagePhone ?></span>
        </div>
    </div> -->

</div>