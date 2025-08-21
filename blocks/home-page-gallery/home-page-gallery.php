<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image_array = !empty(get_field('home-page-gallery')) ? get_field('home-page-gallery') : [];


?>

<div block-name="home-gallery" class="relative container flex flex-col justify-center items-center gap-y-16 my-20">
    <div class="container-lg auto-rows-[260px] grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3  gap-2 p-0">
        <?php foreach ($image_array as $index => $product_item): ?>
            <div class="relative group <?= $index === 0 ? 'md:col-span-3' : 'col-span-1' ?>">
                <!-- Image -->
                <?php if ($product_item['image']) : ?> <img class="w-full h-full object-cover" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /><?php endif; ?>
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/40 text-white text-center px-4 overflow-hidden cursor-pointer">
                    <!-- Animated container: starts at bottom, slides to center -->
                    <div class="absolute left-1/2 bottom-4 transform -translate-x-1/2 transition-all duration-500
                    group-hover:top-1/2 group-hover:bottom-auto group-hover:-translate-y-1/2 flex flex-col items-center">
                        <!-- Title -->
                        <h5 class="text-xl font-bold font-noto sub-heading1">
                            <?= $product_item['title'] ?>
                        </h5>
                        <div class="bg-[#A99066] w-[90px] h-[4px] my-2 rounded-lg"></div>
                        <!-- Description -->
                        <p class="mt-2 text-[8px] opacity-0 translate-y-4 transition-all duration-500
                      group-hover:opacity-100 group-hover:translate-y-0 font-normal font-lato text-body-md">
                            <?= $product_item['description'] ?>
                        </p>
                        <div class="bg-white my-2 opacity-0 translate-y-4 transition-all duration-500
                      group-hover:opacity-100 group-hover:translate-y-0 rounded-full">
                            <?php if ($product_item['arrow']) : ?><img class="p-[2px] w-[15px] h-[15px]  object-cover object-center" src="<?= $product_item['arrow']['url'] ?>" alt="<?= $product_item['arrow']['alt'] ?>" /> <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>