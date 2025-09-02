<?php

/** 
 * Footer Template
 */

$footerLogo = get_field('footer-logo', 'option');

?>

<!-- <div class="grid grid-flow-col grid-cols-6 gap-[60px]">
                    <div class="grid grid-flow-row col-span-5 gap-[10px]">
                        <a href="" class="text-body-sm font-lato font-normal text-white leading-[24px]">sdfsd</a>
                        <a href="" class="text-body-sm font-lato font-normal text-white leading-[24px]">sdfsd</a>
                        <a href="" class="text-body-sm font-lato font-normal text-white leading-[24px]">sdfsd</a>
                    </div>
                    <div class="grid grid-flow-row col-span-5 gap-[10px]">
                        <a href="" class="text-body-sm font-lato font-normal text-white leading-[24px]">sdfsd</a>
                        <a href="" class="text-body-sm font-lato font-normal text-white leading-[24px]">sdfsd</a>
                        <a href="" class="text-body-sm font-lato font-normal text-white leading-[24px]">sdfsd</a>
                    </div>
                </div> -->



<footer>
    <div class="container-md py-[60px] bg-dark-blue">
        <div class="flex flex-col xl:flex-row justify-between items-center ">
            <div>
                <a href="<?php echo home_url(); ?>">
                    <?php
                    if (!empty($footerLogo)): ?>
                        <img src="<?php echo esc_url($footerLogo['url']); ?>" alt="<?php echo esc_attr($footerLogo['alt']); ?>" class="max-w-[429px] h-[196px]" />
                    <?php endif; ?>
                </a>
            </div>
            <div class="flex flex-col justify-between items-end gap-[120px]">
                <nav>
                    <?php wp_nav_menu(
                        array(
                            'container_id' => 'footer-menu',
                            'container_class' => 'footer-menu-container',
                            'menu_class' => 'footer-menu-menu-container',
                            'theme_location' => 'footer',
                            'li_class' => 'footer-menu-li body-extra-small',
                            'fallback_cb' => false,
                        )
                    ); ?>
                </nav>
            </div>
        </div>


    </div>
</footer>