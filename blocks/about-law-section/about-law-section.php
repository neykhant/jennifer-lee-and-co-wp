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
<div block-name="about-law-section" class="container m-auto sm:max-w-none sm:px-0">
    <div block-name="home-our-advantage" class=" container-md  py-[20px] lg:py-[60px] 2xl:py-[120px] relative h-auto w-full flex flex-col justify-center items-center gap-[20px] lg:gap-[40px]">
        <div class="max-w-[1000px]">
            <h2 class="heading3 font-semibold leading-[60px] text-dark-blue text-center font-noto mb-[10px] md:mb-[20px] xl:mb-[40px]"><?= $homeTextGalleryTitle ?></h2>
            <p class="text-brown-3 leading-[30px] text-body-lg font-normal font-lato mb-[20px] md:mb-[40px] xl:mb-[60px]"><?= $description ?></p>
            <?php if ($HomeTextGalleryImage) : ?><img class=" w-full h-full object-cover" src="<?= $HomeTextGalleryImage['url'] ?>" alt="<?= $HomeTextGalleryImage['alt'] ?>" /> <?php endif; ?>
        </div>
    </div>
</div>

