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


    <div
        class=" fixed bottom-5  right-5 h-[72px] w-[279px] justify-around flex  gap-[10px] items-center bg-dark-green z-50 text-white px-[10px] py-[12px] rounded-[8px] shadow-lg cursor-pointer hover:bg-green hover:text-medium transition bg-[#25D366] ">
        <?php if ($floatingImageBtn) : ?>
            <img class=" h-[40px] w-[40px] object-cover  bg-[#25D366] " src="<?= $floatingImageBtn['url'] ?>" alt="<?= $floatingImageBtn['alt'] ?>" />
        <?php endif; ?>
        <div class="flex flex-col text-body-lg font-lato justify-start  align-baseline">
            <span><?= $floatingImageTex ?></span>
            <span><?= $floatingImagePhone ?></span>
        </div>
    </div>