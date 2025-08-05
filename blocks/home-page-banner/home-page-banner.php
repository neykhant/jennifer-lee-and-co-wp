<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$sub_title = !empty(get_field('sub_title')) ? get_field('sub_title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$floatingImageBtn = !empty(get_field('floating_btn_image')) ? get_field('floating_btn_image') : 'Your text here...';
$floatingImageTex = !empty(get_field('floating_btn_image')) ? get_field('floating_btn_image') : 'Your text here...';
$floatingImagePhone = !empty(get_field('floating_btn_image')) ? get_field('floating_btn_image') : 'Your text here...';


?>
<!-- Gradient Overlay -->
<!-- <div class="absolute inset-0 z-[1]" style="background: radial-gradient(50% 50% at 50% 50%, rgba(11, 19, 24, 0.60) 0%, rgba(11, 19, 24, 0.30) 100%);"></div> -->


<div>
    <div class="bg-gradient-to-r from-black/70 to-black/70 w-full h-[80vh] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute h-full w-full object-cover mix-blend-overlay opacity-90 " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <h2 class="heading1 font-bold text-white text-center font-noto"><?= $sub_title ?></h2>
            <div class="bg-[#A99066] w-[90px] h-[4px] my-10 rounded-lg"></div>
            <h2 class="heading5 font-semibold text-white text-center font-noto"><?= $description ?></h2>
        </div>
    </div>

    <div
    class=" fixed bottom-5  right-5 h-[72px] w-[279px] justify-around flex  gap-[10px] items-center bg-dark-green z-50 text-white px-[10px] py-[12px] rounded-[8px] shadow-lg cursor-pointer hover:bg-green hover:text-medium transition bg-[#25D366] ">
     <?php if ($floatingImageBtn) : ?>
            <img class=" h-[40px] w-[40px] object-cover  bg-[#25D366] " src="<?= $floatingImageBtn['url'] ?>" alt="<?= $floatingImageBtn['alt'] ?>" />
        <?php endif; ?>
    <div class="flex flex-col text-body-lg font-lato justify-start  align-baseline">
        <span>免費法律咨詢</span>
        <span>Whatsapp 68961168</span>
    </div>
</div>
</div>

<!-- <div block-name="home-banner" class="HomeProducts relative min-h-screen w-full flex justify-center items-center">
    <?php if ($image) : ?>
        <img class="absolute inset-0 w-full h-full object-cover object-center" src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
    <?php endif; ?>

    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/30 z-[1]"></div>

    <div class="container mx-auto relative z-[2] flex justify-center items-center h-full text-white text-3xl">
        <div class="container-md flex justify-center items-center flex-col h-full">
            <h2 class="heading1 font-bold text-white text-center"><?= $title ?></h2>
            <h2 class="heading1 font-bold text-white text-center"><?= $sub_title ?></h2>
            <div class="bg-[#A99066] w-[90px] h-[4px] my-10 rounded-lg"></div>
            <h2 class="heading3 font-bold text-white text-center"><?= $description ?></h2>
        </div>
    </div>
</div> -->