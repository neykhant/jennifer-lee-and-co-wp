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
    <?php include get_template_directory() . '/blocks/common/others/banner/other-page-banner.php';
    render_page_banner($image, $title);
    ?>
    <?php include get_template_directory() . '/blocks/common/others/other-container-start.php'; ?>

    <?php foreach ($contents as $index => $product_item): ?>
        <div class="flex flex-col justify-center items-start mb-5 xl:mb-10 last:mb-0">
            <div class="sub-heading1 text-black mb-[10px] leading-[36px] uppercase font-bold font-noto"><?= $product_item['title']; ?></div>
            <div class="text-body-lg copyright-section leading-[30px] font-lato font-normal text-body-text"><?= $product_item['description']; ?></div>
        </div>
    <?php endforeach; ?>

    <?php include get_template_directory() . '/blocks/common/others/other-container-end.php'; ?>

</div>