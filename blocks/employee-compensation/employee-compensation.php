<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$heading = !empty(get_field('heading')) ? get_field('heading') : 'Your text here...';
$heading2 = !empty(get_field('heading-2')) ? get_field('heading-2') : 'Your text here...';
$subHeading = !empty(get_field('sub-heading')) ? get_field('sub-heading') : 'Your text here...';
$contents = !empty(get_field('content-list')) ? get_field('content-list') : [];
$cards = !empty(get_field('card-list')) ? get_field('card-list') : [];
$menuList = !empty(get_field('menu-list')) ? get_field('menu-list') : [];

?>

<div block-name="employee-compensation">
    <div class="bg-gradient-to-r from-black/70 to-black/70 w-full min-h-[400px] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute h-full w-full object-cover mix-blend-overlay opacity-90 " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[4px] my-10 rounded-lg"></div>
        </div>
    </div>

    <?php include get_template_directory() . '/blocks/common/employee-container/employee-container-start.php'; ?>

    <?php include get_template_directory() . '/blocks/common/employee-dropdown/employee-dropdown.php';
    renderDropdown("Select", $menuList, "menu1");
    ?>

    <div class="flex flex-col justify-between items-start gap-[24px] col-span-full lg:col-span-9 lg:pr-[80px] lg:border-r-2 lg:border-r-light-grey">
        <div class="heading5  w-full text-start px-[24px] py-[16px] font-semibold text-dark-blue font-noto bg-light-grey"><?= $heading ?></div>
        <div class="px-[24px] flex flex-col gap-[24px] w-full">
            <p class="text-body-lg font-normal leading-[30px] text-body-text"><?= $subHeading ?></p>
            <?php foreach ($contents as $index => $product_item): ?>
                <div class="bg-[rgba(238,244,248,0.50)] p-[24px] flex flex-col gap-[12px]">
                    <div class=" sub-heading2 font-noto font-semibold leading-[30px]"><?= $product_item['title'] ?></div>
                    <div class="text-body-lg font-lato font-normal leading-[30px] text-body-text"><?= $product_item['heading'] ?></div>
                    <div class="text-body-md font-lato font-normal leading-[30px] text-body-text copyright-section">
                        <?= $product_item['description'] ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class=" w-full text-start bg-light-grey font-noto heading5 px-[24px] py-[16px] font-semibold ">
            <?= $heading2 ?>
        </div>
        <div class="w-full grid grid-cols-1 md:grid-cols-2  gap-[20px]">
            <?php foreach ($cards as $index => $product_item): ?>
                <div class="p-[20px] lg:p-[40px]  border border-light-grey ">
                    <div class="flex justify-center items-center gap-[24px] ">
                        <?php if (!empty($product_item['image'])) : ?>
                            <img class="h-[30px] w-[30px] object-cover" src="<?= esc_url($product_item['image']['url']) ?>" alt="<?= esc_attr($product_item['image']['alt']) ?>" />
                        <?php endif; ?>
                        <div class="flex flex-col gap-[8px] flex-1">
                            <div class="text-black font-noto sub-heading2 font-semibold leading-[30px]"><?= esc_html($product_item['title']) ?></div>
                            <p class="text-body-text leading-[30px] text-body-lg font-lato font-normal"><?= esc_html($product_item['description']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-span-full lg:col-span-3 pl-[80px] hidden lg:block">
        <div class="flex flex-col gap-[16px]">
            <?php foreach ($menuList as $index => $product_item):
                $link_url = $product_item['name']['url'];
                $link_title = $product_item['name']['title'];
                $link_target = $product_item['name']['target'] ? $product_item['name']['target'] : '_self';
            ?>

                <?php if ($index === 0): ?>
                    <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="text-dark-blue hover:text-brown-1 transition-colors duration-500 ease-in cursor-pointer sub-heading2 font-noto font-semibold leading-[30px]">
                        <?= $link_title ?>
                    </a>
                    <div class="bg-brown-1 w-[90px] h-[6px] my-[10px]"></div>
                <?php else: ?>
                    <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="text-black group hover:text-brown-1 cursor-pointer flex justify-start items-center text-body-lg font-lato font-normal leading-[30px]">
                        <div class="w-0 h-[2px] bg-brown-2 group-hover:w-[15px] mr-[8px] transition-all duration-500 ease-in-out"></div>
                        <?= $link_title ?>
                    </a>
                <?php endif; ?>

            <?php endforeach; ?>
        </div>
    </div>
    <?php include get_template_directory() . '/blocks/common/employee-container/employee-container-end.php'; ?>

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