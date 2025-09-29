<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$chooseTitle = !empty(get_field('choose-title')) ? get_field('choose-title') : 'Your text here...';
$chooseDescription = !empty(get_field('choose-description')) ? get_field('choose-description') : 'Your text here...';

?>

<div block-name="about-services" class="container m-auto sm:max-w-none sm:px-0">
    <div class="container-md flex flex-col xl:flex-row justify-between items-center gap-[15px] md:gap-[30px]  xl:gap-[60px] py-[30px] md:py-[60px] xl:py-[120px]">
        <p class=" flex-[1_0_0] text-wrap xl:text-nowrap heading4 font-semibold leading-[54px] font-noto text-dark-blue"><?= $title ?></p>
        <p class="text-body-text font-lato font-normal text-body-lg leading-[30px]"><?= $description ?></p>
    </div>
    <div class="relative xl:pb-[120px] md:pb-[60px] py-10 flex flex-col gap-10 md:gap-0">
        <div class="max-w-[900px]  aspect-[900/473]">
            <?php if ($image) : ?>
                <img class=" h-full w-full object-center object-cover " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
            <?php endif; ?>
        </div>
        <div class="bg-light-blue p-[28px] md:p-[40px] xl:p-[80px] z-10 
        md:absolute top-[45%] left-[80%]
              md:-translate-x-[80%] md:-translate-y-1/2
         text-center  w-full max-w-[900px] flex flex-col justify-center items-start gap-[10px] lg:gap-[20px]">
            <p class="heading4 font-semibold font-noto text-dark-blue leading-[54px]"><?= $chooseTitle ?></p>
            <p class="text-start text-body-text font-lato font-normal text-body-lg leading-[30px] "><?= $chooseDescription ?></p>
        </div>
    </div>
</div>