<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$image_array = !empty(get_field('our-team-card-list')) ? get_field('our-team-card-list') : [];

?>

<div class="flex flex-col justify-between items-center container-sm gap-[60px] lg:gap-[120px] mt-[120px] mb-[60px] lg:mb-[120px]">
    <?php foreach ($image_array as $index => $product_item): ?>
        <div class=" flex flex-col lg:flex-row justify-center items-center gap-[40px] xl:gap-[80px] <?= $index === 0 ? '' : '' ?>">
            <?php if ($product_item['image']) : ?> <img class="w-[441px] aspect-[2/3] h-[660px] object-cover" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /><?php endif; ?>
            <div class="flex flex-col px-[20px] xl:px-[40px] py-[40px] lg:py-[96px] gap-[40px] xl:gap-[80px]">
                <div class="flex flex-col gap-[20px]">
                    <h5 class="font-semibold font-noto text-eye-brow leading-[26px] text-brown-2">
                        <?= $product_item['title'] ?>
                    </h5>
                    <p class="font-semibold font-noto heading5 leading-normal text-dark-blue">
                        <?= $product_item['name'] ?>
                    </p>
                    <p class="mt-2
                           font-normal font-lato text-body-md leading-[27px] text-body-text">
                        <?= $product_item['description'] ?>
                    </p>

                </div>
                <div class="flex flex-col gap-[5px]">
                    <p class="mt-1
                           font-normal font-noto text-eye-brow leading-[27px] text-black-400">
                        <?= $product_item['education'] ?>
                    </p>
                    <p class="mt-1
                           font-normal font-lato text-body-md leading-[27px] capitalize text-body-text">
                        <?= $product_item['education_1'] ?>
                    </p>
                    <p class="mt-1
                           font-normal font-lato text-body-md leading-[27px] capitalize text-body-text">
                        <?= $product_item['education_2'] ?>
                    </p>
                    <p class="mt-1
                           font-normal font-lato text-body-md leading-[27px] capitalize text-body-text">
                        <?= $product_item['education_3'] ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

