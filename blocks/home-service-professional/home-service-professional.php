<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$homeFooterBannerTitle = !empty(get_field('home-page-footer-banner-title')) ? get_field('home-page-footer-banner-title') : 'Your text here...';
$homeFooterBannerDescription = !empty(get_field('home-page-footer-banner-description')) ? get_field('home-page-footer-banner-description') : 'Your text here...';
$homeFooterBannerList = !empty(get_field('home-page-footer-banner-list')) ? get_field('home-page-footer-banner-list') : 'Your text here...';

?>

<div block-name="home-service-professional" class="container m-auto container-md  py-7 md:py-[60px] xl:py-[120px] flex justify-center items-center flex-col">
    <div class="max-w-[1000px] flex justify-center items-center flex-col">
        <h2 class="text-dark-blue heading2 font-noto font-bold leading-normal"><?= $homeFooterBannerTitle ?></h2>
        <div class="bg-brown-1 w-[90px] h-[4px] my-2 md:my-4 xl:my-8 rounded-lg"></div>
        <p class=" font-lato font-normal text-body-lg leading-[30px] text-brown-3 text-center mb-3 md:mb-9 xl:mb-[60px]"><?= $homeFooterBannerDescription ?></p>
    </div>
    <div class="flex flex-col w-full  md:flex-row gap-8 max-w-[1360px]">
        <?php foreach ($homeFooterBannerList as $index => $item): ?>
            <div class="flex flex-col gap-5 w-full md:w-[calc(25%-8px)] items-center">
                <img class="w-auto h-[100px] object-contain " src="<?= $item['image']['url'] ?>" alt="<?= $item['image']['alt'] ?>" />
                <p class=" font-noto font-bold sub-heading3 capitalize text-dark-blue"><?= $item['title'] ?></p>
            </div>
        <?php endforeach; ?>

    </div>
</div>