<?php

/** 
 * Header Template
 */

$headerLogo = get_field('header_logo', 'option') ;


 ?>

<header id="header" x-header :class="$store.header.isScrollDown ? 'scrolled-down' : 'scrolled-up'">
   header logo
   <div>
<!-- 
<a href="<?php echo home_url(); ?>">
               <?php
               if (!empty($headerLogo)): ?>
                  <img src="<?php echo esc_url($headerLogo['url']); ?>" alt="<?php echo esc_attr($headerLogo['alt']); ?>" class="max-w-[204px]" />
               <?php endif; ?>
            </a>

 <nav>
                     <?php wp_nav_menu(
                        array(
                           'container_id' => 'primary-menu',
                           'container_class' => 'primary-menu-container',
                           'menu_class' => 'primary-menu-menu-container',
                           'theme_location' => 'primary',
                           'li_class' => 'primary-menu-li body-extra-small',
                           'fallback_cb' => false,
                        )
                     ); ?>
                  </nav>

   </div> -->
</header>
