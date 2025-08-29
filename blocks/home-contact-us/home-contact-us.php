<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */



$homeFooterBannerFormImage = !empty(get_field('home-page-footer-banner-image')) ? get_field('home-page-footer-banner-image') : 'Your text here...';
$homeFooterBannerFormTitle = !empty(get_field('home-contact-us-title')) ? get_field('home-contact-us-title') : 'Your text here..ss.';
$homeFooterBannerIcon = !empty(get_field('home-footer-banner-icon')) ? get_field('home-footer-banner-icon') : 'Your text here...';
$homeFooterBannerFormInfoTitle = !empty(get_field('home-footer-banner-info-title')) ? get_field('home-footer-banner-info-title') : 'Your text here...';
$homeFooterBannerFormInfoDescription = !empty(get_field('home-footer-banner-info-description')) ? get_field('home-footer-banner-info-description') : 'Your text here...';
$homeFooterBannerFormInfoPhoneNo = !empty(get_field('home-footer-banner-info-phone-no')) ? get_field('home-footer-banner-info-phone-no') : 'Your text here...';

$homeFooterLocationList = !empty(get_field('home-location-list')) ? get_field('home-location-list') : [];
$form_id = !empty(get_field('form-id')) ? get_field('form-id') : null;

?>

<!-- <?php echo $homeFooterBannerFormTitle; ?> -->


<div class=" min-h-screen grid grid-cols-1 md:grid-cols-2">
    <!-- Background with linear-gradient + image -->
    <div
        class="container-md h-full bg-cover bg-no-repeat bg-center bg-red-200 "
        style="background: linear-gradient(0deg, rgba(22, 40, 52, 0.80), rgba(22, 40, 52, 0.80)), url('<?= $homeFooterBannerFormImage['url'] ?>') lightgray 50% / cover no-repeat;">
        <!-- Optional: Content over background -->
        <div class="heading3 grid grid-cols-1 justify-center pt-[30px] px-2 md:px-0 h-full text-white">
            <h2 class="text-start heading2 font-noto font-bold "><?= $homeFooterBannerFormTitle ?></h2>
            <div class="bg-[#A99066] w-[90px] h-[4px] mb-3 rounded-lg"></div>
            <div class="flex justify-center items-center px-[20px] gap-3"
                style="background: rgba(255, 255, 255, 0.20)">
                <img class="w-[60px] h-auto object-center" src="<?= $homeFooterBannerIcon['url'] ?>" alt="<?= $homeFooterBannerIcon['alt'] ?>" />
                <div class="flex flex-col justify-center ">
                    <h1 class="heading5 text-nowrap font-noto font-bold"><?= $homeFooterBannerFormInfoTitle ?></h1>
                    <h1 class="text-body-3 text-nowrap font-normal font-lato"><?= $homeFooterBannerFormInfoDescription ?></h1>
                </div>
                <div class=" w-[50px] md:w-[160px] bg-white h-[2px]"></div>
                <p class="heading3 font-noto font-semibold "><?= $homeFooterBannerFormInfoPhoneNo ?></p>
            </div>
            <div class="flex flex-col justify-center items-center my-8 w-full  gap-10">
                <?php foreach ($homeFooterLocationList as $index => $product_item): ?>
                    <div class="flex justify-start items-start flex-col lg:flex-row gap-6">
                        <img class="w-[300px] max-h-[214px] object-cover" src="<?= $product_item['image']['url'] ?>" alt="<?= $product_item['image']['alt'] ?>">
                        <div class="flex flex-col gap-2 justify-center items-start">
                            <h4 class="heading5 font-noto font-semibold "><?= $product_item['title'] ?></h4>
                            <div class="flex flex-row justify-center items-center gap-2">
                                <img class="w-[15px] text-body-3 h-[15px] object-cover" src="<?= $product_item['phone-1-icon']['url'] ?>" alt="<?= $product_item['phone-1-icon']['alt'] ?>">
                                <h4 class="text-body-3 font-normal font-lato"><?= $product_item['phone1'] ?></h4>
                            </div>
                            <div class="flex flex-row justify-center items-center gap-2">
                                <img class="w-[15px] text-body-3 h-[15px] object-cover" src="<?= $product_item['phone-2-icon']['url'] ?>" alt="<?= $product_item['phone-1-icon']['alt'] ?>">
                                <h4 class="text-body-3 font-normal font-lato"><?= $product_item['phone2'] ?></h4>
                            </div>
                            <div class="flex flex-row justify-center items-center gap-2">
                                <img class="w-[15px] text-body-3 h-[15px] object-cover" src="<?= $product_item['mail-icon']['url'] ?>" alt="<?= $product_item['mail-icon']['alt'] ?>">
                                <h5 class="text-body-3 font-normal font-lato"><?= $product_item['mail'] ?></h5>
                            </div>
                            <div class="flex flex-row justify-center items-center gap-2">
                                <img class="w-[15px]text-body-3 h-[15px] object-cover" src="<?= $product_item['location-icon']['url'] ?>" alt="<?= $product_item['location-icon']['alt'] ?>">
                                <h6 class="text-body-3 font-normal font-lato"><?= $product_item['location'] ?></h6>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Right side -->
    <div class="flex justify-center items-center p-[120px] bg-[#EEF4F8]">
        <!-- Your right side content -->
        <div class="right-form-column w-full" id="contactUs-form">
            <?= ($form_id) ? do_shortcode('[wpforms id="' . $form_id . '"]') : '' ?>
        </div>
    </div>
</div>