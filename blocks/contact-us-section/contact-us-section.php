<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$footerImage = !empty(get_field('footer-image')) ? get_field('footer-image') : 'Your text here...';
$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$cards = !empty(get_field('location-list')) ? get_field('location-list') : [];
$form_id = !empty(get_field('form-id')) ? get_field('form-id') : null;
$contact_form_title = !empty(get_field('contact_form_title')) ? get_field('contact_form_title') : null;



?>


<div block-name="contact-us-section">
    <div class="bg-gradient-to-r from-black/70 to-black/90 w-full min-h-[400px] relative flex justify-center">
        <?php if ($image) : ?>
            <img class="absolute inset-0 h-full w-full object-cover " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
        <?php endif; ?>
        <!-- Gradient overlay -->
        <div class="absolute inset-0"
            style="background: radial-gradient(50% 50% at 50% 50%, rgba(11, 19, 24, 0.20) 0%, rgba(11, 19, 24, 0.12) 100%), 
                radial-gradient(50% 50% at 50% 50%, rgba(11, 19, 24, 0.60) 0%, rgba(11, 19, 24, 0.30) 100%);">
        </div>

        <!-- Content -->
        <div class="relative flex flex-col justify-center items-center z-10">
            <h2 class="heading1 font-bold text-white text-center font-noto"><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[6px] my-10 "></div>
        </div>
    </div>

    <div class="container sm:max-w-none sm:px-0">
        <div class="container-sm grid grid-cols-1 place-items-center py-[60px] lg:py-[120px]">
            <div class="w-full max-w-[1360px] justify-between flex xl:flex-col flex-col items-stretch gap-8 lg:gap-10 col-span-full lg:col-span-12">
                <div class="flex flex-col xl:flex-row gap-8 lg:gap-10">
                    <?php foreach ($cards as $index => $product_item): ?>
                        <div class="p-[0px] w-full  basis-[calc(50%-10px)]  flex  flex-col justify-center items-start gap-[32px] ">
                            <div class="flex lg:p-10 p-5 <?= $index == 0 ? '' : 'bg-[rgba(230,230,230,0.30)]' ?>  border border-light-grey w-full  flex-col justify-center items-start gap-[32px]">
                                <?php if (!empty($product_item['image'])) : ?>
                                    <img class="h-[60px] w-[60px] object-cover aspect-square" src="<?= esc_url($product_item['image']['url']) ?>" alt="<?= esc_attr($product_item['image']['alt']) ?>" />
                                <?php endif; ?>
                                <div class="flex flex-col items-start gap-[15px] lg:gap-8">
                                    <div>
                                        <div class="text-dark-blue font-noto sub-heading1 font-bold leading-[42px]"><?= esc_html($product_item['title']) ?></div>
                                        <p class="text-body-text leading-[30px] text-body-lg font-lato font-normal"><?= esc_html($product_item['description']) ?></p>
                                    </div>
                                    <?php if (!empty($product_item['button-text'])) : ?>
                                        <button
                                            onclick="document.getElementById('section2').scrollIntoView({ behavior: 'smooth' });"
                                            class=" text-black text-body-md hover:bg-brown-1 hover:border-brown-1 transition duration-300 ease-in-out hover:text-white font-lato font-medium px-6 py-4 border border-black leading-normal capitalize">
                                            <?= esc_html($product_item['button-text']) ?>
                                        </button>
                                    <?php endif; ?>

                                    <?php if (!empty($product_item['phone-no'])) : ?>
                                        <a href="tel:<?= esc_html($product_item['phone-no']) ?>" class="  heading3 font-noto font-semibold text-dark-blue leading-[60px]">
                                            <?= esc_html($product_item['phone-no']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex flex-col xl:flex-row gap-8 lg:gap-10">
                    <?php foreach ($cards as $index => $product_item): ?>
                        <div class="p-[0px] w-full  basis-[calc(50%-10px)]  flex  flex-col justify-center items-start gap-[32px] ">
                            <div class="w-full flex flex-col p-4 lg:p-8 bg-light-blue flex-1 gap-6">
                                <div class="relative w-full h-auto md:h-[214px] md:min-h-[399px] lg:max-h-[400px] overflow-hidden">
                                    <iframe
                                        class="w-full h-full"
                                        src="<?= $product_item['location_link'] ?>"
                                        style="border:0;"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                                <div class="sub-heading1 font-noto font-bold leading-[42px] text-black"><?= esc_html($product_item['location-title']) ?></div>
                                <div class="flex flex-col gap-4 xl:gap-5">
                                    <div class="flex justify-start gap-[10px] items-center w-full">
                                        <?php if ($product_item['location-phone1-image']) : ?>
                                            <img class=" h-[24px] w-[24px] object-cover " src="<?= $product_item['location-phone1-image']['url'] ?>" alt="<?= $product_item['location-phone1-image']['alt'] ?>" />
                                        <?php endif; ?>
                                        <a href="tel:<?= $product_item['location-phone-no-1'] ?>" class="text-body-lg font-lato font-normal leading-[30px] text-body-text">
                                            <?= $product_item['location-phone-no-1'] ?>
                                        </a>
                                    </div>
                                    <div class="flex justify-start gap-[10px] items-center w-full">
                                        <?php if ($product_item['location-phone2-image']) : ?>
                                            <img class=" h-[24px] w-[24px] object-cover " src="<?= $product_item['location-phone2-image']['url'] ?>" alt="<?= $product_item['location-phone2-image']['alt'] ?>" />
                                        <?php endif; ?>
                                        <a href="tel:<?= $product_item['location-phone-no-2'] ?>" class="text-body-lg font-lato font-normal leading-[30px] text-body-text">
                                            <?= $product_item['location-phone-no-2'] ?>
                                        </a>
                                    </div>
                                    <div class="flex justify-start gap-[10px] items-center w-full">
                                        <?php if ($product_item['location-mail-image']) : ?>
                                            <img class=" h-[24px] w-[24px] object-cover " src="<?= $product_item['location-mail-image']['url'] ?>" alt="<?= $product_item['location-mail-image']['alt'] ?>" />
                                        <?php endif; ?>
                                        <a href="mailto:<?= $product_item['location-mail-text'] ?>" class="text-body-lg font-lato font-normal leading-[30px] text-body-text">
                                            <?= $product_item['location-mail-text'] ?>
                                        </a>
                                    </div>
                                    <div class="flex justify-start gap-[10px] items-center w-full">
                                        <?php if ($product_item['location-icon']) : ?>
                                            <img class=" h-[24px] w-[24px] object-cover " src="<?= $product_item['location-icon']['url'] ?>" alt="<?= $product_item['location-icon']['alt'] ?>" />
                                        <?php endif; ?>
                                        <p class="text-body-lg font-lato font-normal leading-[30px] text-body-text"><?= esc_html($product_item['location-text']) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>





        <!-- <div class="bg-gradient-to-r from-black/70 to-black/70 w-full h-[1052px] relative flex justify-center">
        <?php if ($footerImage) : ?>
            <img class="absolute h-full w-full object-cover mix-blend-overlay opacity-90 " src="<?= $footerImage['url'] ?>" alt="<?= $footerImage['alt'] ?>" />
        <?php endif; ?>
        <div class="flex justify-center items-center flex-col">
            <h2 class="heading1 font-bold text-white text-center font-noto "><?= $title ?></h2>
            <div class="bg-brown-1 w-[90px] h-[4px] my-10 rounded-lg"></div>
        </div>
        </div> -->
    </div>
    <div id="section2">
        <div class="relative  flex justify-center items-center py-3 lg:py-[30px] xl:py-[60px]">
            <?php if ($footerImage) : ?>
                <img class="absolute h-full w-full object-cover filter blur-[2px] " src="<?= $footerImage['url'] ?>" alt="<?= $footerImage['alt'] ?>" />
            <?php endif; ?>
            <div class="absolute inset-0 bg-[rgba(243,241,239,0.70)]"></div>
            <div class="relative w-[80%] lg:w-1/2 xl:max-w-[1000px] flex flex-col justify-center items-center p-[20px] md:p-[30px] xl:p-[60px]  bg-white">
                <!-- Your right side content -->
                <div class="heading5 font-noto font-semibold leading-normal text-black mb-8"><?= $contact_form_title ?></div>
                <div class="right-form-column w-full" id="contactUs-form">
                    <?php
                    if ($form_id) {
                        gravity_form(
                            $form_id,        // Form ID
                            false,           // Display title
                            false,           // Display description
                            false,           // Display inactive
                            '',              // Field values (array/string)
                            true,            // AJAX enabled
                            1                // Tab index start
                        );
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Select all number fields inside WPForms
        const numberInputs = document.querySelectorAll('.wpforms-field-number input[type="number"]');

        numberInputs.forEach((input) => {
            // Prevent typing minus sign
            input.addEventListener("keydown", (e) => {
                if (e.key === "-" || e.key === "e" || e.key === "+") {
                    e.preventDefault();
                }
            });

            // Prevent pasting negative numbers
            input.addEventListener("paste", (e) => {
                const paste = (e.clipboardData || window.clipboardData).getData("text");
                if (paste.includes("-")) {
                    e.preventDefault();
                }
            });

            // Clear value if user somehow enters a negative number
            input.addEventListener("input", () => {
                if (input.value < 0) {
                    input.value = "";
                }
            });
        });
    });

    // document.addEventListener("DOMContentLoaded", function() {
    //     setTimeout(() => {
    //         const forms = document.querySelectorAll('.chosen-search-input.default');
    //         console.log("found inputs:", forms);

    //         forms.forEach(function(input) {
    //             console.log("inpuuuuuuu", input);
    //             if (input.value.trim() === 'Click to select...') {
    //                 input.value = '點擊選擇...';
    //             }
    //         });
    //     }, 500);
    // });



    // document.addEventListener("DOMContentLoaded", function() {
    //     // Wait for Chosen to render
    //     setTimeout(() => {
    //         const chosenInputs = document.querySelectorAll('.chosen-search-input');

    //         chosenInputs.forEach((input) => {
    //             // Initial replace (in case it's already default)
    //             if (input.classList.contains('default') && input.value.trim() === 'Click to select...') {
    //                 input.value = '點擊選擇...';
    //             }

    //             // Watch for class changes
    //             const observer = new MutationObserver(() => {
    //                 if (input.classList.contains('default')) {
    //                     // When default is re-added
    //                     if (input.value.trim() === 'Click to select...') {
    //                         input.value = '點擊選擇...';
    //                     }
    //                 } else {
    //                     // When typing or removing default
    //                     if (input.value.trim() === '點擊選擇...') {
    //                         input.value = '';
    //                     }
    //                 }
    //             });

    //             // Observe attribute/class changes
    //             observer.observe(input, {
    //                 attributes: true,
    //                 attributeFilter: ['class']
    //             });
    //         });
    //     }, 500);
    // });



    // document.addEventListener('gform_post_render', function() {
    //     const chosenInputs = document.querySelectorAll('.chosen-search-input');

    //     chosenInputs.forEach((input) => {
    //         // Initial replace (in case it's already default)
    //         if (input.classList.contains('default') && input.value.trim() === 'Click to select...') {
    //             input.value = '點擊選擇...';
    //         }

    //         // Watch for class changes (default toggling)
    //         const observer = new MutationObserver(() => {
    //             if (input.classList.contains('default')) {
    //                 if (input.value.trim() === 'Click to select...') {
    //                     input.value = '點擊選擇...';
    //                 }
    //             } else {
    //                 if (input.value.trim() === '點擊選擇...') {
    //                     input.value = '';
    //                 }
    //             }
    //         });

    //         observer.observe(input, {
    //             attributes: true,
    //             attributeFilter: ['class']
    //         });
    //     });
    // });

    // document.addEventListener('gform_post_render', function() {
    //     const currentLang = document.documentElement.lang || 'en-US';
    //     const isChinese = currentLang.startsWith('zh');

    //     const placeholderText = isChinese ? '點擊選擇...' : 'Click to select...';

    //     const chosenInputs = document.querySelectorAll('.chosen-search-input');

    //     chosenInputs.forEach((input) => {
    //         // Initial replace
    //         if (input.classList.contains('default') && input.value.trim() === 'Click to select...') {
    //             input.value = placeholderText;
    //         }

    //         // Observe for class changes
    //         const observer = new MutationObserver(() => {
    //             if (input.classList.contains('default')) {
    //                 if (input.value.trim() === 'Click to select...' ||
    //                     input.value.trim() === '點擊選擇...') {
    //                     input.value = placeholderText;
    //                 }
    //             } else {
    //                 if (input.value.trim() === placeholderText) {
    //                     input.value = '';
    //                 }
    //             }
    //         });

    //         observer.observe(input, {
    //             attributes: true,
    //             attributeFilter: ['class']
    //         });
    //     });
    // });


    // (function() {
    //     function updateChosenPlaceholder() {
    //         console.log("rrrrrr")
    //         const currentLang = document.documentElement.lang || 'en-US';
    //         const isChinese = currentLang.startsWith('zh');

    //         const placeholderText = isChinese ?
    //             '請選擇（可多選）' // Chinese text
    //             :
    //             'Please select (you can choose multiple)'; // English text

    //         const chosenInputs = document.querySelectorAll('.chosen-search-input');
    //         console.log("returnsssss", chosenInputs);
    //         if (!chosenInputs.length) return false; // form not ready yet

    //         chosenInputs.forEach((input) => {
    //             // Initial replace
    //             if (input.classList.contains('default') &&
    //                 (input.value.trim() === 'Click to select...' ||
    //                     input.value.trim() === '請選擇（可多選）')) {
    //                 input.value = placeholderText;
    //             }

    //             // Observe for class changes (default toggling)
    //             const observer = new MutationObserver(() => {
    //                 if (input.classList.contains('default')) {
    //                     if (
    //                         input.value.trim() === 'Click to select...' ||
    //                         input.value.trim() === '請選擇（可多選）' ||
    //                         input.value.trim() === 'Please select (you can choose multiple)' ||
    //                         input.value.trim() === '請選擇（可多選）'
    //                     ) {
    //                         input.value = placeholderText;
    //                     }
    //                 } else {
    //                     if (input.value.trim() === placeholderText) {
    //                         input.value = '';
    //                     }
    //                 }
    //             });

    //             observer.observe(input, {
    //                 attributes: true,
    //                 attributeFilter: ['class'],
    //             });
    //         });

    //         return true; // success
    //     }

    //     // --- 1️⃣ Run when Gravity Form finishes rendering ---
    //     document.addEventListener('gform_post_render', updateChosenPlaceholder);

    //     // --- 2️⃣ Poll until the form actually appears (fallback for slow loads) ---
    //     const waitForForm = setInterval(() => {
    //         if (updateChosenPlaceholder()) clearInterval(waitForForm);
    //     }, 300);

    //     // --- 3️⃣ Stop polling after 5 seconds (safety) ---
    //     setTimeout(() => clearInterval(waitForForm), 5000);
    // })();




    // (function() {
    //     function updateChosenPlaceholder() {
    //         console.log("rrrrrr")

    //         const placeholderText = 'Please select (you can choose multiple)';

    //         const chosenInputs = document.querySelectorAll('.chosen-search-input');
    //         if (!chosenInputs.length) return false; // form not ready yet
    //         console.log("asdf", chosenInputs)
    //         chosenInputs.forEach((input) => {
    //             // Initial replace
    //             if (
    //                 input.classList.contains('default') &&
    //                 (input.value.trim() === 'Click to select...' ||
    //                     input.value.trim() === '點擊選擇...' ||
    //                     input.value.trim() === '請選擇（可多選）')
    //             ) {
    //                 input.value = placeholderText;
    //             }

    //             // Observe for class changes (default toggling)
    //             const observer = new MutationObserver(() => {
    //                 if (input.classList.contains('default')) {
    //                     if (
    //                         input.value.trim() === 'Click to select...' ||
    //                         input.value.trim() === '點擊選擇...' ||
    //                         input.value.trim() === '請選擇（可多選）' ||
    //                         input.value.trim() === 'Please select (you can choose multiple)'
    //                     ) {
    //                         input.value = placeholderText;
    //                     }
    //                 } else {
    //                     if (input.value.trim() === placeholderText) {
    //                         input.value = '';
    //                     }
    //                 }
    //             });

    //             observer.observe(input, {
    //                 attributes: true,
    //                 attributeFilter: ['class'],
    //             });
    //         });

    //         return true; // success
    //     }

    //     // Run when Gravity Form finishes rendering
    //     document.addEventListener('gform_post_render', updateChosenPlaceholder);

    //     // Poll until the form actually appears (for slow loads)
    //     const waitForForm = setInterval(() => {
    //         if (updateChosenPlaceholder()) clearInterval(waitForForm);
    //     }, 300);

    //     // Stop polling after 5 seconds
    //     setTimeout(() => clearInterval(waitForForm), 5000);
    // })();

    // (function() {
    //     function updateChosenPlaceholder() {
    //         console.log("asdf+=++++++")

    //         const placeholderText = 'Please select (you can choose multiple)';
    //         const chosenInputs = document.querySelectorAll('.chosen-search-input');

    //         // If Chosen hasn't initialized yet, wait and retry
    //         if (!chosenInputs.length) return false;
    //         console.log("asdf", chosenInputs)
    //         chosenInputs.forEach((input) => {
    //             if (
    //                 input.classList.contains('default') &&
    //                 (input.value.trim() === 'Click to select...' ||
    //                     input.value.trim() === '點擊選擇...' ||
    //                     input.value.trim() === '請選擇（可多選）')
    //             ) {
    //                 input.value = placeholderText;
    //             }

    //             // Watch for default toggle
    //             const observer = new MutationObserver(() => {
    //                 if (input.classList.contains('default')) {
    //                     if (
    //                         input.value.trim() === 'Click to select...' ||
    //                         input.value.trim() === '點擊選擇...' ||
    //                         input.value.trim() === '請選擇（可多選）' ||
    //                         input.value.trim() === 'Please select (you can choose multiple)'
    //                     ) {
    //                         input.value = placeholderText;
    //                     }
    //                 } else if (input.value.trim() === placeholderText) {
    //                     input.value = '';
    //                 }
    //             });

    //             observer.observe(input, {
    //                 attributes: true,
    //                 attributeFilter: ['class']
    //             });
    //         });

    //         return true;
    //     }

    //     // 🟢 Trigger when Gravity Form is done rendering
    //     document.addEventListener('gform_post_render', () => {
    //         const checkInterval = setInterval(() => {
    //             const success = updateChosenPlaceholder();
    //             if (success) clearInterval(checkInterval);
    //         }, 200);

    //         // Stop checking after 10 seconds (safety)
    //         setTimeout(() => clearInterval(checkInterval), 10000);
    //     });
    // })();


    (function() {
        function updateChosenPlaceholder() {
            console.log("🎯 Updating placeholder...");
            const placeholderText = 'Please select (you can choose multiple)';
            const chosenInputs = document.querySelectorAll('.chosen-search-input');
            if (!chosenInputs.length) return false;
            console.log("🎯 iiiiiiiiiii", chosenInputs);

            chosenInputs.forEach((input) => {
                if (
                    input.classList.contains('default') &&
                    (input.value.trim() === 'Click to select...' ||
                        input.value.trim() === '點擊選擇...' ||
                        input.value.trim() === '請選擇（可多選）')
                ) {
                    input.value = placeholderText;
                }
            });

            return true;
        }

        // ✅ For AJAX-loaded or multi-step forms
        if (window.jQuery) {
            jQuery(document).on('gform_post_render', function() {
                console.log("🔥 gform_post_render triggered (AJAX form)");
                const checkInterval = setInterval(() => {
                    if (updateChosenPlaceholder()) clearInterval(checkInterval);
                }, 300);
                setTimeout(() => clearInterval(checkInterval), 10000);
            });
        }

        // ✅ For normal static forms (non-AJAX)
        document.addEventListener('DOMContentLoaded', function() {
            console.log("🔥 DOMContentLoaded triggered (static form)");
            const checkInterval = setInterval(() => {
                if (updateChosenPlaceholder()) clearInterval(checkInterval);
            }, 300);
            setTimeout(() => clearInterval(checkInterval), 10000);
        });
    })();

    (function() {
        function updateChosenPlaceholder() {
            const placeholderText = 'Please select (you can choose multiple)';
            const chosenInputs = document.querySelectorAll('.chosen-search-input');
            if (!chosenInputs.length) return false;

            chosenInputs.forEach((input) => {
                // Initial placeholder
                if (
                    input.classList.contains('default') &&
                    (input.value.trim() === 'Click to select...' ||
                        input.value.trim() === '點擊選擇...' ||
                        input.value.trim() === '請選擇（可多選）')
                ) {
                    input.value = placeholderText;
                }

                // Observe class changes for default toggle
                if (!input.dataset.observerAttached) {
                    const observer = new MutationObserver(() => {
                        console.log("rttrtrtrtr---22222222------", placeholderText)

                        if (input.classList.contains('default')) {
                            const value = input.value.trim();
                            console.log("Value:", value);

                            if (value !== '') {
                                input.value = placeholderText;
                                console.log("✅ Input is not empty:", value);
                            } else {
                                // input.value = placeholderText;
                                console.log("⚠️ Input is empty");
                            }

                            console.log("rttrtrtrtr---4444444------", input.value.trim())
                            console.log("rttrtrtrtr---66666666------", input.value.trim() === placeholderText)

                            // Default added → reapply placeholder if empty
                            if (!input.value || input.value.trim() === '') {
                                console.log("rttrtrtrtr---------", placeholderText)
                                input.value = placeholderText;
                            }
                        } else {
                            // Default removed → clear placeholder
                            if (input.value.trim() === placeholderText) {
                                console.log("rttrtrtrtr---------++++++", placeholderText)

                                input.value = '';
                            }
                        }
                    });

                    observer.observe(input, {
                        attributes: true,
                        attributeFilter: ['class'],
                    });

                    input.dataset.observerAttached = 'true'; // prevent multiple observers
                }
            });

            return true;
        }

        // For AJAX forms
        if (window.jQuery) {
            jQuery(document).on('gform_post_render', function() {
                const checkInterval = setInterval(() => {
                    if (updateChosenPlaceholder()) clearInterval(checkInterval);
                }, 300);
                setTimeout(() => clearInterval(checkInterval), 10000);
            });
        }

        // For static forms
        document.addEventListener('DOMContentLoaded', function() {
            const checkInterval = setInterval(() => {
                if (updateChosenPlaceholder()) clearInterval(checkInterval);
            }, 300);
            setTimeout(() => clearInterval(checkInterval), 10000);
        });
    })();
</script>