<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image_array = !empty(get_field('about-recuriting-lawyer-card-list')) ? get_field('about-recuriting-lawyer-card-list') : [];
$headingTitle = !empty(get_field('heading')) ? get_field('heading') : 'Your text here...';

?>


<div block-name="about-recruiting-lawyer-card-list" class="container mx-auto container-md py-[30px] md:py-[60px] xl:py-[120px]">
    <div class="flex justify-center items-center pb-[15px] md:pb-[30px] xl:pb-[60px]">
        <p class="font-noto heading4 text-dark-blue font-semibold leading-[54px]"> <?= $headingTitle ?> </p>
    </div>

    <div class="grid grid-cols-1 gap-2 xl:gap-4 w-full">
        <?php foreach ($image_array as $index => $product_item): ?>
            <div id="section-<?= $index ?>" class=" section <?= $index == 0 ? 'bg-[rgba(169,144,102,0.05)]' : 'bg-none' ?>  flex flex-col  border-[0.5px] border-light-grey p-[20px] lg:p-[40px]">
                <div class="flex justify-between items-start">
                    <div class="flex flex-1 flex-col gap-4 lg:gap-6  w-full">
                        <div class="flex justify-start items-center gap-[24px]">
                            <p class=" sub-heading1 font-bold font-noto leading-[42px] text-dark-blue tracking-[4.2px]"> <?= $product_item['title'] ?> </p>
                            <p class=" text-body-sm font-normal font-lato bg-brown-2 leading-[24px] rounded-[4px] py-0 px-[8px] text-white"> <?= $product_item['button-text'] ?> </p>
                        </div>
                        <div class="text-body-lg font-lato font-normal leading-[30px] text-black"><?= $product_item['description'] ?></div>
                    </div>
                    <img id="btn-<?= $index ?>" src="<?= get_template_directory_uri(); ?>/public/images/<?= $index == 0 ? 'negative' : 'pluss' ?>.svg"
                        class=" collapse-btn p-[2px] w-5 lg:w-[32px]  h-auto cursor-pointer  object-cover object-center"
                        onclick="toggleCollapse('collapse-<?= $index ?>', 
                        'collapse2-<?= $index ?>',
                        'btn-<?= $index ?>', 
                        'line-<?= $index ?>',
                        'section-<?= $index ?>',
                        'wrapper-<?= $index ?>' )" />
                </div>

                <div id="wrapper-<?= $index ?>"
                    style="display: <?= $index == 0 ? 'block' : 'none' ?>;">
                    <div id="line-<?= $index ?>" class="max-w-[1480px] bg-light-grey h-[1px] my-[14px] xl:my-[24px]"></div>
                    <div id="collapse-<?= $index ?>" class="collapse-content mb-[14px] xl:mb-[24px]">
                        <p class="pb-[10px] text-body-lg font-lato font-bold text-body-text"><?php echo $product_item['sub_title1'] ?></p>
                        <span class="copyright-section font-normal leading-[30px] font-lato text-body-md text-body-text"><?= $product_item['content1'] ?> </span>
                    </div>
                    <div id="collapse2-<?= $index ?>" class="collapse-content">
                        <p class="pb-[10px] text-body-lg font-lato font-bold text-body-text"><?php echo $product_item['sub_title2'] ?></p>
                        <span class="copyright-section font-normal leading-[30px] font-lato text-body-md text-body-text"><?= $product_item['content2'] ?> </span>
                    </div>

                    <?php if ($product_item['apply_button_text'] && $product_item['apply_button_mail']): ?>
                        <a href="mailto:<?= $product_item['apply_button_mail'] ?>" target="_self"
                            class="text-button inline-block font-lato leading-normal capitalize bg-brown-2 px-[24px] xl:mt-8 mt:-4 mt-2 py-[16px] text-white">
                            <?= $product_item['apply_button_text'] ?>
                        </a>
                    <?php endif; ?>

                </div>

            </div>
        <?php endforeach; ?>
    </div>
</div>



<script>
    function toggleCollapse(id, id2, btnId, lineId, sectionId, wrapperId) {
        const content = document.getElementById(id);
        const content2 = document.getElementById(id2);
        const button = document.getElementById(btnId);
        const line = document.getElementById(lineId);
        const section = document.getElementById(sectionId);
        const wrapper = document.getElementById(wrapperId);

        // console.log(button);
        if (wrapper.style.display === "none" || wrapper.style.display === "") {
            wrapper.style.display = "block";
            line.style.display = "block";
            content2.style.display = "block";
            content.style.display = "block";
            section.classList.add("bg-[rgba(169,144,102,0.05)]");
            button.src = "<?= get_template_directory_uri(); ?>/public/images/negative.svg";

        } else {
            wrapper.style.display = "none";
            content2.style.display = "none";
            line.style.display = "none";
            content.style.display = "none";
            section.classList.remove("bg-[rgba(169,144,102,0.05)]");
            button.src = "<?= get_template_directory_uri(); ?>/public/images/pluss.svg";

        }

    }
</script>