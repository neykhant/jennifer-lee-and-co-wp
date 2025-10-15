<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$floatingImageBtn = !empty(get_field('floating_btn_image')) ? get_field('floating_btn_image') : [];
$floatingImageTex = !empty(get_field('floating_btn_text')) ? get_field('floating_btn_text') : 'Your text here...';
$floatingImagePhone = !empty(get_field('floating_btn_phone_no')) ? get_field('floating_btn_phone_no') : 'Your text here...';
$floatingWhatsappText = !empty(get_field('floating_button_whatsapp_text')) ? get_field('floating_button_whatsapp_text') : 'Your text here...';

// echo '<script>';
// echo 'console.log(' . json_encode($floatingWhatsappText) . ');';
// echo '</script>';
?>

<a href="https://wa.me/<?= $floatingImagePhone ?>">
    <div
        class=" fixed bottom-5  right-5   z-50 text-white  rounded-[8px] cursor-pointer  transition bg-green-1 hover:bg-green-2 ">
        <div class="flex justify-center items-center px-[10px] py-[8px] xl:px-[16px] xl:py-[12px]">
            <?php if ($floatingImageBtn) : ?>
                <img class="mr-0 lg:mr-[10px] h-[40px] w-[40px] object-cover  bg-green-1 hover:bg-green-2 bg-transparent" src="<?= $floatingImageBtn['url'] ?>" alt="<?= $floatingImageBtn['alt'] ?>" />
            <?php endif; ?>
            <div class="flex flex-col text-body-lg font-lato justify-start  align-baseline">
                <span class="font-semibold font-lato leading-[20px] lg:leading-[30px] capitalize font-language"><?= $floatingImageTex ?></span>
                <div class="flex justify-center items-center">
                    <span class="font-semibold font-lato text-body-lg leading-[20px] lg:leading-[30px] mr-2">
                        <?= $floatingWhatsappText ?>
                    </span>
                    <span class="font-semibold font-lato text-body-lg leading-[20px] lg:leading-[30px]">
                        <?= $floatingImagePhone ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</a>
