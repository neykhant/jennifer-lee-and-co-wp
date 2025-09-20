<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$headingTitle = !empty(get_field('heading-title')) ? get_field('heading-title') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$titleBtnText = !empty(get_field('title-button')) ? get_field('title-button') : 'Your text here...';
$lastBtnText = !empty(get_field('last-button-text')) ? get_field('last-button-text') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$image_array = !empty(get_field('recruiting-list')) ? get_field('recruiting-list') : [];

?>

<!-- <div block-name="about-recuiting-section" class="container m-auto sm:max-w-none sm:px-0">
    <div class=" container-md pt-[40px] lg:pt-[120px] space-y-[30px]">
        <div class="flex justify-center items-center">
            <p class="font-noto heading4  font-semibold leading-[54px]"> <?= $headingTitle ?> </p>
        </div>
        <div class=" bg-[rgba(169,144,102,0.05)] p-[20px] lg:p-[40px] flex flex-col justify-start gap-[24px] items-start">
            <div class="flex justify-start items-center gap-[20px]">
                <p class=" sub-heading1 font-bold font-noto text-dark-blue leading-[42px]"> <?= $title ?> </p>
                <p class=" text-body-sm font-normal leading-[24px] font-lato bg-brown-2 rounded-[4px] py-0 px-[8px] text-white"> <?= $titleBtnText ?> </p>
            </div>
            <p class=" text-body-lg font-normal font-lato text-black"> <?= $description ?> </p>
            <div class="max-w-[1480px] bg-light-grey h-[1px]"></div>
            
            <?php foreach ($image_array as $index => $product_item): ?>
                <div class="flex flex-col ">
                    <div class="text-body-lg font-lato font-bold text-body-text"><?= $product_item['sub-title'] ?></div>
                    <ul class=" list-disc  pl-5 space-y-[5px]">
                        <li class="mt-1  marker:text-body-text font-normal leading-[30px] font-lato text-body-md text-body-text">
                            <?= $product_item['description-1'] ?>
                        </li>
                        <li class="mt-1  marker:text-body-text font-normal font-lato leading-[27px] text-body-md text-body-text">
                            <?= $product_item['description-2'] ?>
                        </li>
                        <li class="mt-1  marker:text-body-text font-normal font-lato leading-[27px] text-body-md text-body-text">
                            <?= $product_item['description-3'] ?>
                        </li>
                        <li class="mt-1  marker:text-body-text font-normal font-lato leading-[27px] text-body-md text-body-text">
                            <?= $product_item['description-4'] ?>
                        </li>
                        <li class="mt-1  marker:text-body-text font-normal font-lato leading-[27px] text-body-md text-body-text">
                            <?= $product_item['description-5'] ?>
                        </li>
                        <li class="mt-1  marker:text-body-text font-normal font-lato leading-[27px] text-body-md text-body-text">
                            <?= $product_item['description-6'] ?>
                        </li>
                    </ul>
                </div>
            <?php endforeach; ?>
            <button class="bg-brown-2 px-[24px] py-[16px] text-white"><?= $lastBtnText ?></button>
        </div>

    </div>
</div> -->