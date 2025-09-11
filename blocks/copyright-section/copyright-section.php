<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$contents = !empty(get_field('content-list')) ? get_field('content-list') : [];

?>


<div block-name="copyright-section">
    <!-- <div class="bg-gradient-to-r from-black/70 to-black/70 w-full min-h-[400px] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute h-full w-full object-center object-cover mix-blend-overlay opacity-90 " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[6px] my-10 "></div>
        </div>
    </div> -->
    <?php include get_template_directory() . '/blocks/common/others/banner/other-page-banner.php';
    render_page_banner($image, $title);
    ?>
    <?php include get_template_directory() . '/blocks/common/others/other-container-start.php'; ?>

    <?php foreach ($contents as $index => $product_item): ?>
        <div class="flex flex-col justify-center items-start mb-2 md:mb-5 xl:mb-10 last:mb-0">
            <div class="sub-heading1 mb-1 xl:mb-[10px] leading-[36px] uppercase font-bold font-noto"><?= $product_item['title']; ?></div>
            <div class="text-body-lg copyright-section leading-[30px] font-lato font-normal text-body-text"><?= $product_item['description']; ?></div>
        </div>
    <?php endforeach; ?>

    <?php include get_template_directory() . '/blocks/common/others/other-container-end.php'; ?>

</div>