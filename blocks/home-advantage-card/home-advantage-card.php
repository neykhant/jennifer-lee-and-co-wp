<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$HomeTextGalleryImage = !empty(get_field('home-page-text-gallery-image')) ? get_field('home-page-text-gallery-image') : 'Your text here...';
$homeTextGalleryTitle = !empty(get_field('home-page-text-gallery-title')) ? get_field('home-page-text-gallery-title') : 'Your text here...';
$homeTextGalleryList = !empty(get_field('home-page-text-gallery-list')) ? get_field('home-page-text-gallery-list') : 'Your text here...';

?>

<div block-name="home-our-advantage" class="py-[60px] container sm:py-20 2xl:py-[100px] relative h-auto w-full flex justify-center items-center">
    <?php if ($HomeTextGalleryImage) : ?><img class="absolute inset-0 w-full h-full object-cover" src="<?= $HomeTextGalleryImage['url'] ?>" alt="<?= $HomeTextGalleryImage['alt'] ?>" /> <?php endif; ?>
    <div class=" mx-auto relative z-10 flex justify-center items-center h-full text-white text-3xl">
        <div class=" flex justify-center items-center flex-col h-full">
            <h2 class="heading2 font-bold text-white text-center my-3 font-noto "><?= $homeTextGalleryTitle ?></h2>
            <div class="bg-[#A99066] w-[90px] h-[4px] mb-8 rounded-lg"></div>
            <div class="relative w-full container-md flex flex-col md:flex-row flex-wrap justify-center items-stretch gap-8 md:gap-8 p-4">
                <?php foreach ($homeTextGalleryList as $index => $item): ?>
                    <div class="w-full md:w-[calc(33%-22px)] bg-white min-h-[216px]  flex flex-col justify-start items-center p-10 relative">
                        <h1 class="text-dark-blue sub-heading2 font-noto font-semibold"><?= $item['title'] ?></h1>
                        <div class="bg-[#E3D8D8] w-[318px] h-[2px] my-5 rounded-lg"></div>
                        <p class="text-[#656363] text-body-lg font-normal font-lato"><?= $item['description'] ?></p>
                        <div class="bg-brown-2 text-center text-body-lg gap-[10px] flex justify-center items-center rounded-full absolute top-[-25px] translate-x-[-50%] left-[50%] w-[50px] h-[50px]">
                            <?= $item['number'] ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>