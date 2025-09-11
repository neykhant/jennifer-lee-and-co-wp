<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$homeTitle = !empty(get_field('home-page-gallery-title')) ? get_field('home-page-gallery-title') : 'Your text here...';
$homeDescription = !empty(get_field('home-page-gallery-description')) ? get_field('home-page-gallery-description') : 'Your text here...';
$HomeImage = !empty(get_field('home-page-gallery-image')) ? get_field('home-page-gallery-image') : 'Your text here...erwewer';

?>

<div block-name="home-page-about-us" class="relative container m-auto container-sm flex md:flex-row flex-col justify-center gap-x-10 md:gap-x-[60px]  xl:gap-x-[120px] gap-y-[60px] lg:gap-y-24 h-auto pt-[60px] lg:pt-0 pb-[60px] md:pb-[80px] xl:pb-[120px]">
    <div class="w-full md:max-w-[440px]">
        <h5 class="heading2 font-semibold font-noto leading-normal text-dark-blue ">
            <?= $homeTitle ?>
        </h5>
        <div class="bg-brown-1 w-[90px] h-[6px] my-5 lg:my-8 "></div>
        <p class="text-body-lg font-normal font-lato text-brown-3 leading-[30px]"><?= $homeDescription ?></p>
    </div>
    <div class=" w-full md:max-w-[880px] aspect-[880/450] ">
        <?php if ($HomeImage) : ?><img class="w-full  h-full object-cover [clip-path:polygon(0_0,100%_0,100%_100%,20%_100%,0_70%)]" src="<?= $HomeImage['url'] ?>" alt="<?= $HomeImage['alt'] ?>" /> <?php endif; ?>
        <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-none lg:bg-light-blue -z-10"></div>
    </div>
</div>