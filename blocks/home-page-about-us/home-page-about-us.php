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

<div class="container-sm flex md:flex-row flex-col justify-center gap-x-20 gap-y-24 h-auto my-24">
    <div class="w-full md:w-[50%]">
        <h5 class="heading2 font-semibold font-noto text-[#162834] ">
            <?= $homeTitle ?>
        </h5>
        <div class="bg-[#A99066] w-[90px] h-[4px] my-2 rounded-lg"></div>
        <p class="text-body-lg font-normal font-lato text-[#656363]"><?= $homeDescription ?></p>
    </div>
    <div class="w-full md:w-[50%] min-h-full relative">
        <?php if ($HomeImage) : ?><img class="w-full h-full object-cover [clip-path:polygon(0_0,100%_0,100%_100%,20%_100%,0_70%)]" src="<?= $HomeImage['url'] ?>" alt="<?= $HomeImage['alt'] ?>" /> <?php endif; ?>
    </div>
</div>