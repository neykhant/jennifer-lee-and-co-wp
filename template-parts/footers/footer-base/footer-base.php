<?php

/** 
 * Footer Template
 */

$footerLogo = get_field('footer-logo', 'option');

?>

<footer>
    <div class="container m-auto sm:max-w-none sm:px-0 bg-dark-blue lg:bg-none">
        <div class="container-md flex flex-col py-[30px] lg:py-[60px] bg-dark-blue">
            <div class="flex flex-col md:flex-row justify-between items-center sm:items-start mb-[12] md:mb-[22px] xl:mb-[44px]">
                <div>
                    <a href="<?php echo home_url(); ?>">
                        <?php
                        if (!empty($footerLogo)): ?>
                            <img src="<?php echo esc_url($footerLogo['url']); ?>" alt="<?php echo esc_attr($footerLogo['alt']); ?>" class="w-[200px] sm:w-[250px] md:w-[350px] lg:w-[429px] h-auto" />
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
            <div class="text-body-sm font-lato font-normal leading-[24px] text-white">
                <span class="">Jennifer Lee & Co., Solicitors © Copyright 2025 | </span> <span class="text-[rgba(255,255,255,0.50)]">由Visible One設計 </span> | 版權所有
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