<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$image_array = !empty(get_field('coperate_list')) ? get_field('coperate_list') : [];

?>

<div block-name="about-coperate-list" class="bg-[rgba(169,144,102,0.05)] container m-auto sm:max-w-none sm:px-0">
    <div class="md:mb-10 mb-5 xl:mb-[100px] container-md py-[40px] lg:py-[60px] xl:py-[100px] relative h-auto w-full flex flex-col justify-center items-center gap-[30px] lg:gap-[80px]">
        <h2 class="heading3 font-semibold leading-[60px] not-italic  text-center font-noto text-dark-blue"><?= $title ?></h2>
        <div class="flex flex-col lg:flex-row justify-center items-center gap-10  ">
            <!-- grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 -->
            <?php foreach ($image_array as $index => $product_item): ?>
                <div class="flex items-center gap-[40px] <?= $index === array_key_last($image_array) ? 'lg:flex-col'  : 'lg:flex-row' ?>">
                    <div tabindex="0" onclick="setActive(this)" class="group image-card cursor-pointer group focus:opacity-100 
                    <?= $index === 0 ? 'active opacity-100' : '' ?> 
                     relative  md:w-[250px]  2xl:w-[300px] flex flex-col justify-between items-center text-center gap-4">
                        <?php if ($product_item['image']) : ?>
                            <!-- <img class=" group-[.active]:opacity-100  opacity-50  w-[80px] h-[80px] object-cover " src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>" /> -->
                            <img class="w-[80px] h-[80px] object-cover 
                opacity-100
                [filter:brightness(0)_saturate(100%)_invert(88%)_sepia(0%)_saturate(0%)_hue-rotate(178deg)_brightness(95%)_contrast(90%)]
                group-[.active]:filter-none"
                                src="<?= $product_item['image']['url'] ?>"
                                alt="<?= $product_item['image']['alt'] ?>" />
                        <?php endif; ?>
                        <div class=" font-bold font-noto sub-heading2  group-[.active]:text-brown-1 text-dark-white">
                            <?= $product_item['title'] ?>
                        </div>
                        <p class=" font-normal font-lato text-body-md  group-[.active]:text-brown-3 text-dark-white">
                            <?= $product_item['description'] ?>
                        </p>
                    </div>

                    <?php if ($index !== array_key_last($image_array)): ?>
                        <div class="hidden 3xl:block min-w-[30px] w-[150px] sm:w-[20px] lg:w-[30px] xl:w-[50px] 2xl:w-[50px] 4xl:w-[100px] 6xl:w-[150px] bg-dark-white h-[2px] <?= $index === array_key_last($image_array) ? 'lg:hidden w-0' : '' ?>">
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


<script>
    function setActive(clickedDiv) {
        document.querySelectorAll('.image-card').forEach(div => {
            div.classList.remove('active', 'opacity-100');
            div.classList.add('opacity-100');
        });

        // Set clicked div to opacity-100
        clickedDiv.classList.add('active', 'opacity-100');
        clickedDiv.classList.remove('opacity-100');
    }
</script>