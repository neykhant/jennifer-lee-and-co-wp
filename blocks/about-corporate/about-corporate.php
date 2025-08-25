<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$image_array = !empty(get_field('coperate_list')) ? get_field('coperate_list') : [];

?>

<div block-name="about-coperate-list" class="py-[60px]  container-md sm:py-20 2xl:py-[90px] relative h-auto w-full flex flex-col justify-center items-center gap-16">
    <h2 class="heading3 font-bold  text-center font-noto "><?= $title ?></h2>
    <div class="grid sm:grid-cols-2 md:grid-cols-3  gap-28  ">
        <?php foreach ($image_array as $index => $product_item): ?>
            <div tabindex="0" class=" cursor-pointer group focus:opacity-100 opacity-30  relative  w-[300px] flex flex-col justify-between items-center gap-4">
                <?php if ($product_item['image']) : ?> <img class="  w-[80px] h-[80px] object-cover " src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /><?php endif; ?>
                <div class=" font-bold font-noto sub-heading2  text-brown-1">
                    <?= $product_item['title'] ?>
                </div>
                <p class=" font-normal font-lato text-body-md  text-brown-3">
                    <?= $product_item['description'] ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</div>