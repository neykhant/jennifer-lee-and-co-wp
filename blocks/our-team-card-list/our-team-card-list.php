<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$image_array = !empty(get_field('our-team-card-list')) ? get_field('our-team-card-list') : [];

?>

<div block-name="our-team-card-list" class="container mx-auto">
    <div class="flex flex-col justify-between items-center container-sm mt-[15px] md:mt-[60px] xl:mt-[120px] mb-[10px] md:mb-[20px] lg:mb-[60px] xl:mb-[120px]">
        <?php foreach ($image_array as $index => $product_item): ?>
            <div class="flex flex-col justify-between items-center w-full">
                <div class="<?= $index === 0 ? 'xl:bg-light-blue' : '' ?> flex flex-col xl:flex-row justify-center md:items-center xl:items-stretch 
                <?= $index === 0
                    ? 'mb-[20px] xl:mb-[60px]  '
                    : ($index === count($image_array) - 1
                        ? 'mt-[30px] xl:mt-[60px]'
                        : 'my-[20px] xl:my-[60px]') ?>">
                    <?php if ($product_item['image']) : ?> <img class="flex-1 mb-[10px] lg:mb-[0px] mr-0 xl:mr-[20px] 2xl:mr-[60px] w-full max-w-[441px] h-auto object-cover" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /><?php endif; ?>
                        <!--  -->
                    <div class="<?= $index === 0 ? 'bg-light-blue' : '' ?> flex flex-col px-[20px]  xl:px-[40px] py-[20px] md:py-[40px] xl:py-[95px]">
                        <div class="flex flex-col gap-[20px]">
                            <h5 class="font-semibold font-noto text-body-lg not-italic leading-[32px] text-brown-2">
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
                        <div class="w-full h-[2px] bg-light-grey my-[10px] md:my-[20px] xl:my-[40px]"></div>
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
                <?php if ($index !== array_key_last($image_array)): ?>
                    <div class="w-full h-[2px] bg-light-blue"></div>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>
    </div>
</div>