<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image_array = !empty(get_field('home-page-gallery')) ? get_field('home-page-gallery') : [];


?>

<div block-name="home-page-gallery" class="relative mx-auto container-lg flex flex-col justify-center items-center gap-y-16 py-[40px] lg:py-[100px]">
    <div class="auto-rows-[260px] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3  gap-2 p-0">
        <?php foreach ($image_array as $index => $product_item):
            $link_url = $product_item['link']['url'];
            $link_target = $product_item['link']['target'] ? $product_item['link']['target'] : '_self';
        ?>
            <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="relative group <?= $index === 0 ? 'md:col-span-3' : 'col-span-1' ?>">
                <!-- Image -->
                <?php if ($product_item['image']) : ?> <img class="w-full h-full object-cover" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /><?php endif; ?>
                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/70  text-white text-center px-4 overflow-hidden cursor-pointer">
                    <!-- bg-[linear-gradient(180deg,rgba(0,0,0,0)_0%,rgba(0,0,0,0.7)_60.17%)] -->
                    <!-- Animated container: starts at bottom, slides to center -->
                    <div class="absolute left-1/2 <?= $index === 0 ? 'bottom-[-2rem]' : 'bottom-[-6rem]' ?>  transform -translate-x-1/2 transition-all duration-500
                    group-hover:top-1/2 group-hover:bottom-auto group-hover:-translate-y-1/2 flex flex-col items-center">
                        <!-- Title -->
                        <h5 class="sub-heading1 font-bold font-noto leading-[42px]">
                            <?= $product_item['title'] ?>
                        </h5>
                        <div class="bg-brown-1 w-[90px] h-[4px] my-2 rounded-lg"></div>
                        <!-- Description -->
                        <p class="mt-2 opacity-0 translate-y-4 transition-all duration-500
                      group-hover:opacity-100 group-hover:translate-y-0 font-normal leading-[27px] font-lato text-body-md">
                            <?= $product_item['description'] ?>
                        </p>
                        <div class="bg-white my-2 opacity-0 translate-y-4 transition-all duration-500
                      group-hover:opacity-100 group-hover:translate-y-0 rounded-full">
                            <?php if ($product_item['arrow']) : ?><img class="p-[2px] w-[16px] h-[16px]  object-cover object-center" src="<?= $product_item['arrow']['url'] ?>" alt="<?= $product_item['arrow']['alt'] ?>" /> <?php endif; ?>
                        </div>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

</div>