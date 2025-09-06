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

<div block-name="privacy-policy-section">
    <div class="bg-gradient-to-r from-black/70 to-black/70 w-full min-h-[400px] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute h-full w-full object-cover mix-blend-overlay opacity-90 " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[4px] my-10 rounded-lg"></div>
        </div>
    </div>
    <?php include get_template_directory() . '/blocks/common/others/other-container-start.php'; ?>

    <div class="flex flex-col justify-center items-start xl:mb-10 md:mb-5 mb-2">
        <div class="text-body-lg font-lato font-normal leading-[30px] text-body-text"><?= $heading ?></div>
    </div>
    <?php foreach ($contents as $index => $product_item): ?>
        <div class="flex flex-col justify-center items-start mb-2 md:mb-5 xl:mb-10 last:mb-0">
            <div class="sub-heading1 mb-1 xl:mb-[10px] text-black leading-[36px] uppercase font-bold font-noto"><?= $product_item['title']; ?></div>
            <div class="text-body-lg copyright-section font-lato leading-[30px] font-normal text-body-text"><?= $product_item['description']; ?></div>
        </div>
    <?php endforeach; ?>

    <?php include get_template_directory() . '/blocks/common/others/other-container-end.php'; ?>

</div>