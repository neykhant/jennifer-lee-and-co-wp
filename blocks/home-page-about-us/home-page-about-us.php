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

<div block-name="home-page-about-us" class="container m-auto container-sm flex md:flex-row flex-col justify-center gap-x-[60px] lg:gap-x-[120px] gap-y-10 lg:gap-y-24 h-auto pb-[60px] lg:pb-[120px]">
    <div class="w-full md:w-[50%]">
        <h5 class="heading2 font-semibold font-noto leading-normal text-dark-blue ">
            <?= $homeTitle ?>
        </h5>
        <div class="bg-brown-1 w-[90px] h-[4px] my-[32px] rounded-lg"></div>
        <p class="text-body-lg font-normal font-lato text-brown-3 leading-[30px]"><?= $homeDescription ?></p>
    </div>
    <div class="w-full md:w-[50%] min-h-full relative">
        <?php if ($HomeImage) : ?><img class="w-full h-full object-cover [clip-path:polygon(0_0,100%_0,100%_100%,20%_100%,0_70%)]" src="<?= $HomeImage['url'] ?>" alt="<?= $HomeImage['alt'] ?>" /> <?php endif; ?>
    </div>
</div>