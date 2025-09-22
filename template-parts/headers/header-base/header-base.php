<?php

/** 
 * Header Template
 */

$header_logo = get_field('header_logo', 'option');
$header_contact_link = !empty(get_field('header_contact_link', 'option')) ? get_field('header_contact_link', 'option') : [];

?>

<header id="header" x-header :class="$store.header.isScrollDown ? 'scrolled-down' : 'scrolled-up'">
   <div class=" bg-dark-blue">
      <div class="container-lg flex justify-between px-5 py-6">
         <div>
            <a href="<?php echo home_url(); ?>" class="lg:inline-flex items-center">
               <?php if ($header_logo): ?><img class="xl:w-[399px] md:w-[300px] w-[250px] max-w-[399px]" src="<?= $header_logo['url'] ?>" alt="<?= $header_logo['alt'] ?>" /> <?php endif; ?>
            </a>
         </div>

         <div class="hidden lg:!flex px-5 xs:px-10 lg:px-0 lg:ml-5 zr-menu-wrapper">
            <div class="py-5 w-full block lg:hidden zr-menu-close">
               <img class="ml-auto w-6 h-6 cursor-pointer" src="<?php echo get_template_directory_uri(); ?>/public/images/close-icon.svg" alt="mobile menu close icon" />
            </div>
            <nav class="">
               <?php
               wp_nav_menu(
                  array(
                     'container_id' => 'primary-menu',
                     'container_class' => 'primary-menu-container',
                     'menu_class' => 'primary-menu-menu-container',
                     'theme_location' => 'primary',
                     'li_class' => 'primary-menu-li',
                     'fallback_cb' => false,
                  )
               );
               ?>
               <div><?php do_action('wpml_add_language_selector'); ?></div>
            </nav>

            <?php if ($header_contact_link):
               $link_url = $header_contact_link['url'];
               $link_title = $header_contact_link['title'];
               $link_target = $header_contact_link['target'] ? $header_contact_link['target'] : '_self'; ?>
               <div class="lg:ml-8 mt-5 xs:mt-1 lg:mt-0 block lg:inline-flex items-center lg:h-full">
                  <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="inline-flex text-white items-center text-body-bold-3 bg-primary-2 py-3 max-h-[48px] px-6 transition-all duration-300 hover:bg-primary">
                     <span class="mr-2"><?= $link_title ?></span>
                     <img class="inline-flex items-center" src="<?php echo get_template_directory_uri(); ?>/public/images/contact-icon.svg" alt="contact icon" />
                  </a>
               </div>
            <?php endif; ?>
            <?php if (($showLanguage ?? false) == true): ?>
               <div class="mt-10 lg:mt-0 lg:ml-8 flex zr-language-wrapper">
                  <?php
                  wp_nav_menu(array(
                     'theme_location' => 'language',
                     'menu_class' => 'flex language-menu',
                     'container' => false,
                  ));
                  ?>
               </div>
            <?php endif; ?>
         </div>

         <div class="flex items-center lg:hidden zr-mobile-menu">
            <img class="cursor-pointer" src="<?php echo get_template_directory_uri(); ?>/public/images/Hamburger.svg" alt="mobile menu icon" />
         </div>
      </div>
   </div>

</header>








<script>
   document.addEventListener("DOMContentLoaded", function() {

      let mobileMenu = document.querySelector("header .zr-mobile-menu");

      let menuClose = document.querySelector("header .zr-menu-close");
      let headerContainer = document.querySelector("header .zr-menu-wrapper");
      let backdrop = document.createElement("div");
      backdrop.className = "backdrop-container anifadeIn";

      mobileMenu && mobileMenu.addEventListener("click", function() {

         document.querySelector("header").appendChild(backdrop);
         headerContainer.style.display = "flex";
         headerContainer.classList.add("anifadeRightToLeft");
      });

      function menuCloseAction() {
         headerContainer.classList.remove("anifadeRightToLeft");
         headerContainer.classList.add("anifadeLeftToRight");
         document.querySelector("header .backdrop-container")?.remove("anifadeIn");
         document.querySelector("header .backdrop-container")?.add("anifadeOut");

         setTimeout(() => {
            document.querySelector("header .backdrop-container")?.remove();
            headerContainer.classList.remove("anifadeLeftToRight");
            headerContainer.style.display = "none";
         }, 700)
      }

      menuClose && menuClose.addEventListener("click", function() {
         menuCloseAction();
      });

      backdrop.addEventListener("click", function() {
         menuCloseAction();
      });

      // const menuItems = document.querySelectorAll("header .primary-menu-menu-container > .menu-item");
      // menuItems && menuItems.forEach(menuItem => {
      //    if (menuItem.querySelector(".sub-menu")) {
      //       menuItem.classList.add("hasSubMenu","show");
      //       const img = document.createElement("img");
      //       img.className = "cursor-pointer absolute top-4 px-[10px] py-[10px] right-0 w-8 h-8 block xl:hidden mobile-dropdown";
      //       img.src = "<?php echo get_template_directory_uri(); ?>/public/images/arrow-down.svg";
      //       img.alt = "";

      //       menuItem.appendChild(img);
      //    } 
      // });

      // let mobileDropDownIcons = document.querySelectorAll("header .mobile-dropdown");
      // mobileDropDownIcons && mobileDropDownIcons.forEach(item => {
      //    item.addEventListener("click", function() {
      //       if(item.parentElement.classList.contains("show")) {
      //          item.parentElement.classList.remove("show");
      //       } else {
      //          item.parentElement.classList.add("show");
      //       }            
      //    })
      // })

      const mediaQuery = window.matchMedia("(max-width: 1279px)");

      function handleScreenChange(event) {
         if (!event.matches) menuCloseAction();
      }
      handleScreenChange(mediaQuery);
      mediaQuery.addEventListener("change", handleScreenChange);

      let languageItems = document.querySelectorAll("header .language-menu .menu-item");
      languageItems && languageItems.forEach(languageItem => {
         let lang = languageItem.querySelector("a").getAttribute("href");
         let langSpanTab = languageItem.querySelector("a span");
         if (langSpanTab) {
            if (lang.includes("cn") || lang.includes("zh-hans")) {
               langSpanTab.innerText = "简";
            } else if (lang.includes("tc")) {
               langSpanTab.innerText = "TC";
            } else if (lang.includes("en")) {
               langSpanTab.innerText = "EN";
            } else {
               langSpanTab.innerText = "EN";
            }
            langSpanTab.style.display = "flex";
         }

      })


   })

   document.addEventListener("DOMContentLoaded", () => {
      // Select the 2nd top-level menu item
      const secondMenu = document.querySelector(
         ".primary-menu-menu-container > .menu-item:nth-child(2)"
      );

      // Select its <a> directly (no class needed)
      const secondMenuLink = document.querySelector(
         ".primary-menu-menu-container > .menu-item:nth-child(2) > a"
      );

      if (secondMenu && secondMenuLink) {
         secondMenuLink.addEventListener("click", (e) => {
            e.preventDefault(); // stop navigation
            // secondMenu.classList.toggle("open"); // toggle class to show/hide submenu
         });
      }
   });

     document.addEventListener("DOMContentLoaded", () => {
      // Select the 2nd top-level menu item
      const secondMenu = document.querySelector(
         ".primary-menu-menu-container > .menu-item:nth-child(3)"
      );

      // Select its <a> directly (no class needed)
      // const secondMenuLink = document.querySelector(
      //    ".primary-menu-menu-container > .menu-item:nth-child(3) > a"
      // );

      // if (secondMenu && secondMenuLink) {
      //    secondMenuLink.addEventListener("click", (e) => {
      //       e.preventDefault(); // stop navigation
      //       secondMenu.classList.toggle("open"); // toggle class to show/hide submenu
      //    });
      // }
   });
</script>