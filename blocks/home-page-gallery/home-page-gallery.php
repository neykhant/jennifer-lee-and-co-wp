<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image_array = !empty(get_field('home-page-gallery')) ? get_field('home-page-gallery') : [];


?>

<div id="home-page-gallery" block-name="home-page-gallery" class="relative container mx-auto container-md flex flex-col justify-center items-center gap-y-16 py-[60px] md:py-[70px] xl:py-[100px]">
    <div class="auto-rows-[260px] grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3  gap-5 lg:gap-2 p-0">
        <?php foreach ($image_array as $index => $product_item):
            $link_url = $product_item['link']['url'];
            $link_target = $product_item['link']['target'] ? $product_item['link']['target'] : '_self';
        ?>
            <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="relative overflow-hidden group <?= $index === 0 ? 'md:col-span-3' : 'col-span-1' ?>">
                <!-- Image -->
                <?php if ($product_item['image']) : ?> <img class="w-full h-full object-cover" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /><?php endif; ?>
                <!-- Overlay -->
                <div class="absolute inset-0 opacity-1000 
                transition-opacity duration-500 
                group-hover:[background:linear-gradient(180deg,rgba(0,0,0,0.48)_0%,rgba(0,0,0,0.63)_28.37%,rgba(0,0,0,0.80)_60.17%)]
            [background:linear-gradient(180deg,rgba(0,0,0,0)_0%,rgba(0,0,0,0.70)_60.17%)]">

                </div>

                <!-- Content -->
                <div class="w-full absolute left-1/2 <?= $index === 0 ? 'bottom-[-5rem] lg:bottom-[-4rem]' : 'bottom-[-5rem] lg:bottom-[-6rem]' ?> 
                transform -translate-x-1/2 transition-all duration-500
                group-hover:top-1/2 group-hover:bottom-auto group-hover:-translate-y-1/2 
                flex flex-col items-center text-white text-center px-4">

                    <h5 class="sub-heading1 font-bold font-noto leading-[42px] tracking-[6.4px]">
                        <?= $product_item['title'] ?>
                    </h5>
                    <div class="bg-brown-1 w-[90px] h-[6px] my-2 "></div>

                    <p class="mt-2 opacity-0 line-clamp-2 translate-y-4 transition-all duration-500
                  group-hover:opacity-100 group-hover:translate-y-0 
                  font-normal leading-[27px] font-lato text-body-md">
                        <?= $product_item['description'] ?>
                    </p>

                    <div class="bg-white my-2 opacity-0 translate-y-4 transition-all duration-500
                    group-hover:opacity-100 group-hover:translate-y-0 rounded-full">
                        <img src="<?= get_template_directory_uri(); ?>/public/images/arrow.png"
                            class="p-[2px] w-[32px] h-[32px] object-cover object-center" />
                    </div>
                </div>


            </a>
        <?php endforeach; ?>
    </div>
    <div class="absolute top-0 right-0 w-1/2 h-full bg-none lg:bg-light-blue -z-10"></div>
</div>