<?php
// dropdown.php

/**
 * Renders a dropdown component (like props in React)
 *
 * @param string $buttonLabel   Text for the button
 * @param array  $menuList      Array of menu items
 * @param string|null $id       Optional unique ID
 * @param string $buttonClass   Extra CSS classes for button
 * @param string $menuClass     Extra CSS classes for dropdown menu
 */
function renderDropdown(
    $buttonLabel,
    $menuList,
    $id = null,
    // $buttonClass = "w-full px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 focus:outline-none",
    // $menuClass = "w-full absolute mt-2 bg-white border border-gray-200 rounded-lg shadow-lg"
) {
    $dropdownId = $id ?? uniqid("dropdown_"); // unique id if not provided
    $firstItem = !empty($menuList) ? reset($menuList) : null;
?>
    <div class="relative inline-block text-left my-5 lg:hidden">
        <button
            id="dropdownButton"
            class="dropdown-btn w-full px-4 py-2 bg-light-grey text-black rounded-lg shadow hover:bg-slate-200 focus:outline-none">
            <?= $firstItem['name']['title'] ?>
        </button>
        <div
            id="dropdownMenu"
            class="hidden w-full absolute mt-2 bg-white border border-gray-200 rounded-lg shadow-lg">
            <?php foreach ($menuList as $index => $product_item):
                $link_url = $product_item['name']['url'];
                $link_title = $product_item['name']['title'];
                $link_target = $product_item['name']['target'] ? $product_item['name']['target'] : '_self';
            ?>
                <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="block px-4 py-2 hover:bg-gray-100"> <?= $link_title ?></a>
            <?php endforeach; ?>
        </div>
    </div>
<?php
}
?>



<!-- <div class="relative inline-block text-left my-5 ">
                <button
                    id="dropdownButton"
                    class=" w-full px-4 py-2 bg-light-grey text-black rounded-lg shadow hover:bg-slate-200 focus:outline-none">
                    Select
                </button>
                <div
                    id="dropdownMenu"
                    class="hidden w-full absolute mt-2 bg-white border border-gray-200 rounded-lg shadow-lg">
                    <?php foreach ($menuList as $index => $product_item):
                        $link_url = $product_item['name']['url'];
                        $link_title = $product_item['name']['title'];
                        $link_target = $product_item['name']['target'] ? $product_item['name']['target'] : '_self';
                    ?>
                        <a href="<?= $link_url ?>" target="<?= $link_target ?>" class="block px-4 py-2 hover:bg-gray-100"> <?= $link_title ?></a>
                    <?php endforeach; ?>
                </div>
            </div> -->