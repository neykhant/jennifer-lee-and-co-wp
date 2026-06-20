<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : [];
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$heading = !empty(get_field('heading')) ? get_field('heading') : 'Your text here...';
$heading2 = !empty(get_field('heading-2')) ? get_field('heading-2') : 'Your text here...';
$subHeading = !empty(get_field('sub-heading')) ? get_field('sub-heading') : 'Your text here...';
$contents = !empty(get_field('content-list')) ? get_field('content-list') : [];
$cards = !empty(get_field('card-list')) ? get_field('card-list') : [];
$menuList = !empty(get_field('menu-list')) ? get_field('menu-list') : [];
// $menuList = get_field('menu-list') ?: [];


?>

<div block-name="employee-compensation">

    <?php if (!empty($image) && !empty($title)): ?>
        <?php include get_template_directory() . '/blocks/common/others/banner/other-page-banner.php';
        render_page_banner($image, $title);
        ?>
    <?php endif; ?>


    <?php include get_template_directory() . '/blocks/common/employee-container/employee-container-start.php'; ?>





    <div class="flex flex-col justify-between items-start gap-[0px] col-span-full lg:col-span-9 lg:pr-[80px] lg:border-r-2 lg:border-r-light-grey">

        <div class="heading5 mb-6 w-full text-start px-6 py-4 font-semibold text-dark-blue font-noto bg-light-grey"><?= $heading ?></div>

        <div class="px-[24px] flex flex-col gap-5 w-full mb-8 lg:mb-[60px]">
            <p class="text-body-lg font-normal leading-[30px] text-body-text"><?= $subHeading ?></p>
            <?php foreach ($contents as $index => $product_item): ?>
                <div class="bg-[rgba(238,244,248,0.50)] p-[24px] flex flex-col gap-4">
                    <div class=" sub-heading2 font-noto font-semibold leading-[30px] text-dark-blue"><?= $product_item['title'] ?></div>
                    <div class="text-body-lg font-lato font-normal leading-[30px] text-body-text"><?= $product_item['heading'] ?></div>
                    <div class="text-body-md font-lato font-normal leading-[30px] text-body-text copyright-section">
                        <?= $product_item['description'] ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class=" w-full mb-6 text-start text-dark-blue bg-light-grey font-noto heading5 px-6 py-4 font-semibold ">
            <?= $heading2 ?>
        </div>
        <div class="w-full grid grid-cols-1 md:grid-cols-2  gap-[20px]">
            <?php foreach ($cards as $index => $product_item): ?>

                <?php include get_template_directory() . '/blocks/common/other-card/other-card.php';
                render_card($product_item);
                ?>

            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-span-full lg:col-span-3 pl-[80px] hidden lg:block w-full">
        <div class="flex flex-col gap-[16px] w-full">
            <?php foreach ($menuList as $index => $product_item):
                $link_url = $product_item['name']['url'];
                $link_title = $product_item['name']['title'];
                $link_target = $product_item['name']['target'] ? $product_item['name']['target'] : '_self';
            ?>

                <?php if ($index === 0): ?>
                    <div class="text-dark-blue sub-heading2 font-noto font-semibold leading-[30px]">
                        <?= $link_title ?>
                    </div>
                    <div class="bg-brown-1 w-[90px] h-[6px] my-[10px]"></div>
                <?php else: ?>
                     <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="text-black group hover:text-brown-1 cursor-pointer flex justify-start items-center text-body-lg font-lato font-normal leading-[30px]">
                        <div class="group inline-flex items-center">
                            <!-- dash -->
                            <span class="w-6 h-[1px] bg-brown-2 -mr-5 opacity-0
               group-hover:opacity-100 group-hover:h-[3px] group-hover:mr-2
               transition-[margin,opacity,height] duration-700 ease-in-out"></span>
                        </div>
                        <?= $link_title ?>
                    </a>
                    <!-- <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="text-black group hover:text-brown-1 cursor-pointer flex justify-start items-center text-body-lg font-lato font-normal leading-[30px] w-full">
                        <div class="group inline-flex items-center">
                            <span class="w-[20px] h-[1px] bg-brown-2 -mr-5 opacity-0
               group-hover:opacity-100 group-hover:h-[2px] group-hover:mr-[0px]
               transition-[margin,opacity,height] duration-700 ease-in-out "></span>
                        </div>
                        <span
                            class="w-full transition-transform duration-700 ease-in-out group-hover:translate-x-[12px]">
                            <?= $link_title ?>
                        </span>
                    </a> -->
                    <!-- <a href="#"
                        class="text-black group hover:text-brown-1 cursor-pointer flex items-center text-body-lg font-lato font-normal leading-[30px]">

                        <div class="inline-flex items-center overflow-hidden">
                            <span
                                class="w-[20px] h-[1px] bg-brown-2 opacity-0 -translate-x-[10px]
             group-hover:opacity-100 group-hover:h-[2px] group-hover:translate-x-0
             transition-all duration-700 ease-in-out">
                            </span>
                        </div>

                        <span
                            class="transition-transform duration-700 ease-in-out group-hover:translate-x-[12px]">
                            <?= $link_title ?>
                        </span>
                    </a> -->



                <?php endif; ?>

            <?php endforeach; ?>
        </div>
    </div>
    <?php
    if (!defined('REST_REQUEST') || !REST_REQUEST) {
        if (count($menuList) > 0) {
            include_once get_template_directory() . '/blocks/common/employee-dropdown/employee-dropdown.php';
            renderDropdown("Select", $menuList, "menu1");
        }
    }
    ?>
    <?php include_once get_template_directory() . '/blocks/common/employee-container/employee-container-end.php'; ?>


</div>


<script>
    const button = document.getElementById("dropdownButton");
    const menu = document.getElementById("dropdownMenu");

    button.addEventListener("click", () => {
        menu.classList.toggle("hidden");
    });

    // Optional: close dropdown when clicking outside
    document.addEventListener("click", (e) => {
        if (!button.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.add("hidden");
        }
    });
</script>