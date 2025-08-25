<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$HomeTextGalleryImage = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$homeTextGalleryTitle = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';

?>
<div block-name="home-our-advantage" class="py-[60px] container-sm sm:py-20 2xl:py-[120px] relative h-auto w-full flex flex-col justify-center items-center gap-6">
    <h2 class="heading2 font-bold text-dark-blue text-center font-noto "><?= $homeTextGalleryTitle ?></h2>
    <p class="text-brown-3 text-body-lg font-normal font-lato"><?= $description ?></p>
    <?php if ($HomeTextGalleryImage) : ?><img class=" w-full h-full object-cover" src="<?= $HomeTextGalleryImage['url'] ?>" alt="<?= $HomeTextGalleryImage['alt'] ?>" /> <?php endif; ?>
</div>

