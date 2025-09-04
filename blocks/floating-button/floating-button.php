<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$floatingImageBtn = !empty(get_field('floating_btn_image')) ? get_field('floating_btn_image') : 'Your text here...';
$floatingImageTex = !empty(get_field('floating_btn_text')) ? get_field('floating_btn_text') : 'Your text here...';
$floatingImagePhone = !empty(get_field('floating_btn_phone_no')) ? get_field('floating_btn_phone_no') : 'Your text here...';

?>

<a href="tel:<?= $floatingImagePhone ?>">
    <div
        class=" fixed bottom-5  right-5 h-[72px] w-[279px] justify-around flex  items-center bg-dark-green z-50 text-white px-[16px] py-[12px] rounded-[8px] shadow-lg cursor-pointer hover:bg-green hover:text-medium transition bg-green-1 ">
        <?php if ($floatingImageBtn) : ?>
            <img class="mr-[10px] h-[48px] w-[48px] object-cover  bg-green-1 " src="<?= $floatingImageBtn['url'] ?>" alt="<?= $floatingImageBtn['alt'] ?>" />
        <?php endif; ?>
        <div class="flex flex-col text-body-lg font-lato justify-start  align-baseline">
            <span class="font-bold font-lato text-body-lg leading-normal capitalize"><?= $floatingImageTex ?></span>
            <div class="flex justify-center items-center">
                <span class="font-bold font-lato text-body-lg leading-normal capitalize">Whatsapp
                    <a href="tel:<?= $floatingImagePhone ?>"><?= $floatingImagePhone ?></a>
                </span>
            </div>
        </div>
    </div>
</a>