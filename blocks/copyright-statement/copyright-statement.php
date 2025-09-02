<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$title1 = !empty(get_field('title-1')) ? get_field('title-1') : 'Your text here...';
$description1 = !empty(get_field('description-1')) ? get_field('description-1') : 'Your text here...';

$title2 = !empty(get_field('title-2')) ? get_field('title-2') : 'Your text here...';
$description2 = !empty(get_field('description-2')) ? get_field('description-2') : 'Your text here...';

$title3 = !empty(get_field('title-3')) ? get_field('title-3') : 'Your text here...';
$description3 = !empty(get_field('description-3')) ? get_field('description-3') : 'Your text here...';

$title4 = !empty(get_field('title-4')) ? get_field('title-4') : 'Your text here...';
$description4 = !empty(get_field('description-4')) ? get_field('description-4') : 'Your text here...';

$title5 = !empty(get_field('title-5')) ? get_field('title-5') : 'Your text here...';
$description5 = !empty(get_field('description-5')) ? get_field('description-5') : 'Your text here...';

?>

<!-- <div class="container-smm flex flex-col justify-between items-start gap-[40px] py-[80px]">
    <div class="flex flex-col justify-center items-start gap-[10px]">
        <div class="sub-heading1 font-bold font-noto"><?= $title1 ?></div>
        <div class="text-body-lg font-lato font-normal text-body-text"><?= $description1 ?></div>
    </div>
    <div class="flex flex-col justify-center items-start gap-[10px]">
        <div class="sub-heading1 font-bold font-noto"><?= $title2 ?></div>
        <div class="text-body-lg font-lato font-normal text-body-text"><?= $description2 ?></div>
    </div>
    <div class="flex flex-col justify-center items-start gap-[10px]">
        <div class="sub-heading1 font-bold font-noto"><?= $title3 ?></div>
        <div class="text-body-lg font-lato font-normal text-body-text"><?= $description3 ?></div>
    </div>
    <div class="flex flex-col justify-center items-start gap-[10px]">
        <div class="sub-heading1 font-bold font-noto"><?= $title4 ?></div>
        <div class="text-body-lg font-lato font-normal text-body-text"><?= $description4 ?></div>
    </div>
    <div class="flex flex-col justify-center items-start gap-[10px]">
        <div class="sub-heading1 font-bold font-noto"><?= $title5 ?></div>
        <div class="text-body-lg font-lato font-normal text-body-text"><?= $description5 ?></div>
    </div>
</div> -->
