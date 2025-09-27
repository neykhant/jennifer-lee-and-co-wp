<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';

?>


<div block-name="about-recruitment-banner">

    <?php include get_template_directory() . '/blocks/common/others/banner/other-page-banner.php';
    render_page_banner($image, $title);
    ?>


</div>