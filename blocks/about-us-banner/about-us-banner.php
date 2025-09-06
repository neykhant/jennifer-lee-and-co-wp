<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';

?>


<div block-name="about-us-banner">
    <div class="bg-gradient-to-r from-black/70 to-black/90 w-full min-h-[400px] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute inset-0 h-full w-full object-cover " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <!-- Gradient overlay -->
        <div class="absolute inset-0"
            style="background: radial-gradient(50% 50% at 50% 50%, rgba(11, 19, 24, 0.20) 0%, rgba(11, 19, 24, 0.12) 100%), 
                radial-gradient(50% 50% at 50% 50%, rgba(11, 19, 24, 0.60) 0%, rgba(11, 19, 24, 0.30) 100%);">
        </div>

        <!-- Content -->
        <div class="relative flex flex-col justify-center items-center z-10">
            <h2 class="heading1 font-bold text-white text-center font-noto"><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[4px] my-10 rounded-lg"></div>
        </div>


        <!-- <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[4px] my-10 rounded-lg"></div>
        </div> -->
    </div>

</div>