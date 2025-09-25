<?php

/** 
 * Footer Template
 */

$footerLogo = get_field('footer-logo', 'option');
$copyRight = get_field('copy_right_text', 'option');

?>
<!-- sm:max-w-none sm:px-0 -->
<footer>
    <div class=" bg-dark-blue lg:bg-none ">
        <div class="w-full container-md flex flex-col py-[40px] lg:py-[60px] bg-dark-blue">
            <div class="container flex flex-col mb-6 lg:flex-row justify-between items-start lg:items-center sm:items-start gap-8 2xl:gap-[60px]">
                <div class="">
                    <!-- xl:mr-6 md:mr-3 mr-0 mb-[60px] lg:mb-0 -->
                    <a href="<?php echo home_url(); ?>">
                        <?php
                        if (!empty($footerLogo)): ?>
                            <img src="<?php echo esc_url($footerLogo['url']); ?>" alt="<?php echo esc_attr($footerLogo['alt']); ?>" class="md::w-[250px] w-full px-5 lg:px-0 lg:w-[429px] h-auto" />
                        <?php endif; ?>
                    </a>
                </div>
                <div class="flex w-full flex-col justify-between items-end mb-0 lg:mb-0">
                    <nav class="w-full">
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
            <div class="container mx-auto w-full max-w-[1560px] bg-[rgba(255,255,255,0.20)] h-[1px] mb-0 xl:mb-0"></div>
            <div class="container text-body-sm flex justify-center lg:justify-start  font-lato font-normal leading-[24px] text-white">
                <span class="copy-right"><?= $copyRight ?></span>
            </div>
        </div>
    </div>
</footer>



<script>
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    const submenuBtn = document.getElementById("submenu-btn");
    const submenu = document.getElementById("submenu");
    const submenuIcon = document.getElementById("submenu-icon");

    // Toggle mobile menu
    menuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
    });

    // Toggle nested submenu
    submenuBtn.addEventListener("click", () => {
        submenu.classList.toggle("hidden");
        submenuIcon.textContent = submenu.classList.contains("hidden") ? "▼" : "▲";
    });
</script>