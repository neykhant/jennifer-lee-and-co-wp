<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$heading = !empty(get_field('heading')) ? get_field('heading') : 'Your text here...';
$heading2 = !empty(get_field('heading-2')) ? get_field('heading-2') : 'Your text here...';
$subHeading = !empty(get_field('sub-heading')) ? get_field('sub-heading') : 'Your text here...';
$contents = !empty(get_field('content-list')) ? get_field('content-list') : [];
$cards = !empty(get_field('card-list')) ? get_field('card-list') : [];


echo '<script>';
echo 'console.log(' . json_encode($cards) . ');';
echo '</script>';


?>


<div>
    <div class="bg-gradient-to-r from-black/70 to-black/70 w-full min-h-[400px] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute h-full w-full object-cover mix-blend-overlay opacity-90 " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <div class="bg-[#A99066] w-[90px] h-[4px] my-10 rounded-lg"></div>
        </div>
    </div>
    <div class="container-md flex flex-col justify-between items-start gap-[24px] py-[80px]">
        <div class="heading5 w-full text-start px-[24px] py-[16px] font-semibold text-dark-blue font-noto bg-light-grey"><?= $heading ?></div>
        <p class="text-body-lg font-normal leading-[30px] text-body-text"><?= $subHeading ?></p>
        <?php foreach ($contents as $index => $product_item): ?>
            <div class="bg-[rgba(238,244,248,0.50)] p-[24px] flex flex-col gap-[12px]">
                <div class=" sub-heading2 font-noto font-semibold leading-[30px]"><?= $product_item['title'] ?></div>
                <div class="text-body-lg font-lato font-normal leading-[30px] text-body-text"><?= $product_item['heading'] ?></div>
                <div class="text-body-md font-lato font-normal leading-[30px] text-body-text copyright-section">
                    <?= $product_item['description'] ?>
                </div>
            </div>
        <?php endforeach; ?>
        <div class=" w-full text-start bg-light-grey font-noto heading5 px-[24px] py-[16px] font-semibold ">
            <?= $heading2 ?>
        </div>


        <div class="w-full flex flex-wrap justify-between items-center gap-[20px]">
            <?php foreach ($cards as $index => $product_item): ?>
                <div class="p-[40px] basis-[calc(50%-10px)] border border-light-grey">
                    <div class="flex justify-start items-center group-[20px]">
                        <?php if ($product_item['image']) : ?>
                            <img class=" h-[30px] w-[30px] object-cover mr-[24px]" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" />
                        <?php endif; ?>
                        <div class="flex flex-col items-start gap-[8px]">
                            <div><?= $product_item['title'] ?></div>
                            <p><?= $product_item['description'] ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>