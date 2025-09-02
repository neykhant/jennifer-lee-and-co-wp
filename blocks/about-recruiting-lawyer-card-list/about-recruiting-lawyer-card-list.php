<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image_array = !empty(get_field('about-recuriting-lawyer-card-list')) ? get_field('about-recuriting-lawyer-card-list') : [];

?>

<div class=" container-md py-[10px] lg:py-[16px]">
    <div class=" flex flex-col justify-start gap-[16px] items-start">
        <?php foreach ($image_array as $index => $product_item): ?>
            <div class="flex flex-col gap-[24px] border-[0.5px] border-light-grey p-[20px] lg:p-[40px] w-full">
                <div class="flex justify-start items-center gap-[24px]">
                    <p class=" sub-heading1 font-bold font-noto leading-[42px] text-dark-blue"> <?= $product_item['title'] ?> </p>
                    <p class=" text-body-sm font-normal font-lato bg-brown-2 leading-[24px] rounded-[4px] py-0 px-[8px] text-white"> <?= $product_item['button-text'] ?> </p>
                </div>
                <div class="text-body-lg font-lato font-normal leading-[30px] text-black"><?= $product_item['description'] ?></div>
            </div>
        <?php endforeach; ?>
    </div>

</div>