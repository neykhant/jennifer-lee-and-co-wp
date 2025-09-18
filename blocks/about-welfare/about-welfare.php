<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$image_array = !empty(get_field('welfare-list')) ? get_field('welfare-list') : [];

?>

<div block-name="about-welfare" class="container m-auto sm:max-w-none sm:px-0 bg-[rgba(230,230,230,0.40)]">
    <div class="container-md py-10 md:py-[60px] xl:py-[80px]  mt-[0px] flex flex-col items-start justify-center gap-5 md:gap-10 xl:gap-[60px]">
        <div class="flex flex-col justify-between items-start gap-[10px] lg:gap-[20px]">
            <p class=" flex-[1_0_0] text-nowrap heading4 font-semibold font-noto text-dark-blue leading-[54px]"><?= $title ?></p>
            <p class="text-body-text font-lato font-normal text-body-lg leading-[30px]"><?= $description ?></p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 justify-items-center gap-4 md:gap-[30px] xl:gap-[60px] w-full">
            <?php foreach ($image_array as $index => $product_item): ?>
                <div class=" flex w-full  flex-col justify-start items-start space-y-[20px] border-t-4 border-brown-2   <?= $index === 0 ? '' : '' ?>">
                    <div class="mt-[40px]">
                        <?php if ($product_item['image']) : ?> <img class=" w-[80px] h-[80px] object-cover" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /><?php endif; ?>
                    </div>
                    <div class="copyright-section flex flex-col justify-center items-center ml-[0px]">
                        <ul class=" list-disc space-y-[5px]">
                            <li class="mt-1  marker:text-brown-1 font-normal font-lato text-body-lg text-black">
                                <?= $product_item['text-1'] ?>
                            </li>
                            <li class="mt-1  marker:text-brown-1 font-normal font-lato text-body-lg text-black">
                                <?= $product_item['text-2'] ?>
                            </li>
                            <li class="mt-1  marker:text-brown-1 font-normal font-lato text-body-lg text-black">
                                <?= $product_item['text-3'] ?>
                            </li>
                            <?php if (!empty($product_item['text-4'])): ?>
                                <!-- <?= htmlspecialchars($product_item['text-4']) ?> -->
                                <li class="mt-1 marker:text-brown-1 font-normal font-lato text-body-lg text-black">
                                    <?= htmlspecialchars($product_item['text-4']) ?>
                                </li>
                            <?php endif; ?>

                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div>
    </div>
</div>