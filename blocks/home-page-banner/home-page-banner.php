<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : [];
$mobileImage = !empty(get_field('mobile_image')) ? get_field('mobile_image') : [];
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$sub_title = !empty(get_field('sub_title')) ? get_field('sub_title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';

$checkMobileImage = ($mobileImage)? $mobileImage : $image;

?>
        <!-- <img class="absolute h-full w-full object-center lg:object-cover mix-blend-overlay opacity-90 " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" /> -->

<div>
    <div block-name="home-page-banner" class="bg-gradient-to-r from-black/70 to-black/70 w-full h-[800px] relative flex justify-center">


        <?php if ($image) : ?>
            <img class="absolute h-full w-full object-center lg:object-cover mix-blend-overlay opacity-90  !hidden sm:!block"
                src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>


        <?php if ($checkMobileImage): ?>
            <img class="absolute h-full w-full object-center lg:object-cover mix-blend-overlay opacity-90 !block sm:!hidden" src="<?= $checkMobileImage['url'] ?>" alt="<?= $checkMobileImage['alt'] ?>" />
        <?php endif; ?>






        <div class="flex justify-center items-center flex-col">
            <h2 class=" sub-heading1 md:heading1 font-bold text-white text-center font-noto capitalize"><?= $title ?></h2>
            <h2 class="sub-heading1 md:heading1 font-bold text-white text-center font-noto capitalize"><?= $sub_title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[6px] my-5 lg:my-10 "></div>
            <h2 class="mobile-subheading md:heading5  font-semibold text-white text-center font-noto leading-normal"><?= $description ?></h2>
        </div>
    </div>
</div>