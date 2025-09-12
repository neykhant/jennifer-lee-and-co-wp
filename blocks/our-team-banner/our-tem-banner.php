<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';

?>


<div block-name="our-team-banner">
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
</div>