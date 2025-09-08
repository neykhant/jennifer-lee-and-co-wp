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


<div block-name="home-advantage-card" class="container m-auto py-[20px] sm:py-[40px] md:py-[60px] xl:py-[120px] container-md relative h-auto w-full flex justify-center items-center">
    <?php if ($HomeTextGalleryImage) : ?><img class="absolute inset-0 w-full h-full object-cover" src="<?= $HomeTextGalleryImage['url'] ?>" alt="<?= $HomeTextGalleryImage['alt'] ?>" /> <?php endif; ?>
    <div class=" mx-auto relative z-10 flex justify-center items-center h-full text-white">
        <div class=" flex justify-center items-center flex-col h-full">
            <h2 class="heading2 font-bold text-white text-center mb-2 md:mb-4 xl:mb-[32px] font-noto leading-normal"><?= $homeTextGalleryTitle ?></h2>
            <div class="bg-brown-1 w-[90px] h-[4px] mb-4 md:mb-8 xl:mb-[60px] rounded-lg"></div>
            <div class="relative w-full flex flex-col md:flex-col lg:flex-row flex-wrap justify-center items-stretch gap-2 md:gap-4 xl:gap-8 ">
                <!-- gap-8 md:gap-8 -->
                <?php foreach ($homeTextGalleryList as $index => $item): ?>
                    <div class="w-full mb-[60px] lg:w-[calc(33%-22px)] bg-white min-h-[216px]  flex flex-col  flex-[1,0,0] self-stretch items-center p-10 relative">
                        <h1 class="text-dark-blue capitalize sub-heading2 font-noto font-semibold leading-[36px]"><?= $item['title'] ?></h1>
                        <div class="bg-divide-bg w-[70%] md:w-[90%] xl:w-[318px] h-[2px] my-[20px] rounded-lg"></div>
                        <p class="text-body-text text-body-lg font-normal font-lato leading-[30px]"><?= $item['description'] ?></p>
                        <div class="bg-brown-2 text-center text-body-lg gap-[10px] flex justify-center items-center rounded-full absolute top-[-25px] translate-x-[-50%] left-[50%] w-[50px] h-[50px]">
                            <?= $item['number'] ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>