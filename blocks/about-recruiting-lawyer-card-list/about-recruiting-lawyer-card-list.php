<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image_array = !empty(get_field('about-recuriting-lawyer-card-list')) ? get_field('about-recuriting-lawyer-card-list') : [];

?>

<div class=" container-md pb-[30px] mt-[20px]">
    <div class=" flex flex-col justify-start gap-[32px] items-start">
        <?php foreach ($image_array as $index => $product_item): ?>
            <div class="flex flex-col gap-[24px] border-[0.5px] border-light-grey p-[40px] w-full">
                <div class="flex justify-start items-center gap-[20px]">
                    <p class=" sub-heading1 font-bold font-noto text-dark-blue"> <?= $product_item['title'] ?> </p>
                    <p class=" text-body-sm font-normal font-lato bg-brown-2 rounded-[4px] py-0 px-[8px] text-white"> <?= $product_item['button-text'] ?> </p>
                </div>
                <div class="text-body-lg font-lato font-normal text-black"><?= $product_item['description'] ?></div>
            </div>
        <?php endforeach; ?>
    </div>

</div>