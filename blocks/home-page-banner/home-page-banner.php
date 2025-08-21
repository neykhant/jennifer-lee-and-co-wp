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

</div>
</div>
