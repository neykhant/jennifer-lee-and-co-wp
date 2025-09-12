<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$product_items = !empty(get_field('useful-list')) ? get_field('useful-list') : [];

?>

<div class="container sm:max-w-none sm:px-0">
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-[20px] lg:gap-[32px] py-[60px] lg:py-[120px] container-sm">
        <?php foreach ($product_items as $product_item):
            $link_url = $product_item['url-1']['url'];
            $link_title = $product_item['url-1']['title'];
            $link_target = $product_item['url-1']['target'] ? $product_item['url-1']['target'] : '_self'; ?>
            <a href="<?= $link_url ?>" target="<?= $link_target ?>" class=" group cursor-pointer hover:bg-[rgba(169,144,102,0.20)] border-[0.5px] hover:text-brown-2 border-dark-blue hover:border-brown-2 transition duration-500 ease-in-out">
                <div class="text-center">
                    <div class="overflow-hidden p-3 lg:p-5 flex justify-between items-center gap-2 lg:gap-3">
                        <h5 class="text-black sub-heading2 font-noto font-semibold leading-5 lg:leading-[36px] text-left uppercase"><?= $link_title ?></h5>
                        <img src="<?= get_template_directory_uri(); ?>/public/images/arrow2.png"
                            class="group-hover:hidden block  w-[9px] h-[15px] object-cover" />
                        <img src="<?= get_template_directory_uri(); ?>/public/images/color_arrow.png"
                            class="group-hover:block hidden  w-[9px] h-[15px] object-cover" />
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>