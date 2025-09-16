<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$heading = !empty(get_field('heading')) ? get_field('heading') : 'Your text here...';
$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$contents = !empty(get_field('content-list')) ? get_field('content-list') : [];


?>

<div block-name="term-of-use-section" class="">
    <?php include get_template_directory() . '/blocks/common/others/banner/other-page-banner.php';
    render_page_banner($image, $title);
    ?>

    <?php include get_template_directory() . '/blocks/common/others/other-container-start.php'; ?>

    <div class="flex flex-col gap-6 lg:gap-10">
        <div class="flex flex-col justify-center items-start">
            <div class="text-body-lg font-lato leading-[30px] font-normal text-body-text"><?= $heading ?></div>
        </div>

        <?php foreach ($contents as $index => $product_item): ?>
            <div class="flex flex-col justify-center items-start  gap-[12px]">
                <div class="sub-heading2 text-black  font-bold leading-[36px] uppercase font-noto"><?= $product_item['title']; ?></div>
                <div class="text-body-lg copyright-section font-lato leading-[30px] font-normal text-body-text"><?= $product_item['description']; ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php include get_template_directory() . '/blocks/common/others/other-container-end.php'; ?>

</div>