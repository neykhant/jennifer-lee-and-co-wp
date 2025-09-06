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


<div block-name="home-contact-us" class="container m-auto  xl:px-0 min-h-screen grid grid-cols-1 xl:grid-cols-2">
    <!-- Background with linear-gradient + image -->
    <div
        class="container-mlg h-full bg-cover bg-no-repeat bg-center py-[20px] lg:py-[60px] xl:py-[120px]"
        style="background: linear-gradient(0deg, rgba(22, 40, 52, 0.80), rgba(22, 40, 52, 0.80)), url('<?= $homeFooterBannerFormImage['url'] ?>') lightgray 50% / cover no-repeat;">
        <!-- Optional: Content over background -->
        <div class="container m-auto sm:max-w-none sm:px-0">
            <div class="heading3 grid grid-cols-1 justify-center  pt-[30px] px-2 md:px-0 h-full text-white">
                <h2 class="text-start leading-normal heading2 font-noto font-bold "><?= $homeFooterBannerFormTitle ?></h2>
                <div class="bg-brown-1 w-[90px] h-[4px] mb-[30px] xl:mb-[60px] mt-[15px] xl:mt-[32px] rounded-lg"></div>
                <div class="flex flex-wrap xl:flex-row justify-start xl:justify-center items-center px-[20px] gap-3 mb-[30px] xl:mb-[60px]"
                    style="background: rgba(255, 255, 255, 0.20)">
                    <img class="w-[60px] h-auto object-center" src="<?= $homeFooterBannerIcon['url'] ?>" alt="<?= $homeFooterBannerIcon['alt'] ?>" />
                    <div class="flex flex-col justify-center ">
                        <h1 class="heading5 text-nowrap leading-normal font-noto font-bold"><?= $homeFooterBannerFormInfoTitle ?></h1>
                        <h1 class="text-body-sm leading-[24px] text-nowrap font-normal font-lato"><?= $homeFooterBannerFormInfoDescription ?></h1>
                    </div>
                    <div class=" w-[50px] md:w-[160px] bg-white h-[2px]"></div>
                    <a href="tel:<?= $homeFooterBannerFormInfoPhoneNo ?>" class="heading3 font-noto font-semibold leading-[60px] whitespace-nowrap">
                        <?= $homeFooterBannerFormInfoPhoneNo ?>
                    </a>
                    <!-- <p class="heading3 font-noto font-semibold leading-[60px] whitespace-nowrap"><?= $homeFooterBannerFormInfoPhoneNo ?></p> -->
                </div>
                <div class="flex flex-col justify-center items-start mb-4 md:mb-[30px] xl:mb-[60px] w-full ">
                    <?php foreach ($homeFooterLocationList as $index => $product_item): ?>
                        <div class="flex justify-start items-start flex-col xl:flex-row mb-2 md:mb-5 xl:mb-12 last:mb-0">
                            <div class="relative w-full max-w-[300px] h-[214px] max-h-[215px] overflow-hidden mr-2 md:mr-4 xl:mr-6 last:mr-0">
                                <iframe
                                    class="w-full h-full"
                                    src="<?= $product_item['location-link'] ?>"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            <div class="flex flex-col gap-2 justify-center items-start">
                                <h4 class="heading5 font-noto font-semibold leading-normal "><?= $product_item['title'] ?></h4>
                                <div class="flex flex-row justify-center items-center gap-2">
                                    <img class="w-[15px] text-body-3 h-[15px] object-cover" src="<?= $product_item['phone-1-icon']['url'] ?>" alt="<?= $product_item['phone-1-icon']['alt'] ?>">
                                    <!-- <h4 class="text-body-sm leading-[24px] font-normal font-lato"><?= $product_item['phone1'] ?></h4> -->
                                    <a href="tel:<?= $product_item['phone1'] ?>" class="text-body-sm leading-[24px] font-normal font-lato">
                                        <?= $product_item['phone1'] ?>
                                    </a>
                                </div>
                                <div class="flex flex-row justify-center items-center gap-2">
                                    <img class="w-[15px] text-body-3 h-[15px] object-cover" src="<?= $product_item['phone-2-icon']['url'] ?>" alt="<?= $product_item['phone-1-icon']['alt'] ?>">
                                    <a href="tel:<?= $product_item['phone2'] ?>" class="text-body-sm leading-[24px] font-normal font-lato">
                                        <?= $product_item['phone2'] ?>
                                    </a>
                                </div>
                                <div class="flex flex-row justify-center items-center gap-2">
                                    <img class="w-[15px] text-body-3 h-[15px] object-cover" src="<?= $product_item['mail-icon']['url'] ?>" alt="<?= $product_item['mail-icon']['alt'] ?>">
                                    <a href="mailto:<?= $product_item['mail'] ?>" class="text-body-sm leading-[24px] font-normal font-lato">
                                        <?= $product_item['mail'] ?>
                                    </a>
                                </div>
                                <div class="flex flex-row justify-center items-center gap-2">
                                    <img class="w-[18px] text-body-3 h-[18px] object-cover" src="<?= $product_item['location-icon']['url'] ?>" alt="<?= $product_item['location-icon']['alt'] ?>">
                                    <h6 class="text-body-sm leading-[24px] font-normal font-lato"><?= $product_item['location'] ?></h6>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right side -->
    <div class=" h-full sm:max-w-none sm:px-0 bg-light-blue lg:bg-none">
        <div class="flex justify-center items-start xl:items-start py-8 md:py-[60px] xl:py-[120px] container-mlg bg-light-blue">
            <!-- Your right side content -->
            <div class="right-form-column w-full " id="contactUs-form">
                <?= ($form_id) ? do_shortcode('[wpforms id="' . $form_id . '"]') : '' ?>
            </div>
        </div>
    </div>
</div>