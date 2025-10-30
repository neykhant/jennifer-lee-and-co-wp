<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width">
	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
	<?php wp_head(); ?>
</head>

<body <?php body_class('bg-white'); ?>>

	<?php do_action('tailpress_site_before'); ?>

	<div id="page" class="">

		<?php do_action('tailpress_header'); ?>

		<?php do_action('vo_header'); ?>

		<div id="content" class="site-content mt-[var(--header-height)]">

			<?php do_action('tailpress_content_start'); ?>

			<?php
			$image = !empty(get_field('not_found_image', 'option')) ? get_field('not_found_image', 'option') : [];
			$title = !empty(get_field('not_found_title', 'option')) ? get_field('not_found_title', 'option') : [];
			$description = !empty(get_field('not_found_description', 'option')) ? get_field('not_found_description', 'option') : [];
			$button_text = !empty(get_field('not_found_button_text', 'option')) ? get_field('not_found_button_text', 'option') : [];
			?>

			<main>
				<div class="container container-sm m-auto sm:max-w-none sm:px-0 w-full flex justify-center items-center">
					<div class=" w-full h-auto max-w-[1360px] py-[100px] lg:py-[200px] xl:min-h-[calc(100vh-150px)] flex flex-col xl:flex-row items-center gap-9 lg:gap-[40px] xl:gap-[60px] 2xl:gap-[90px] 3xl:gap-[120px] justify-center">
						<?php if ($image) : ?>
							<img class=" h-auto w-[625px] object-center object-cover " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
						<?php endif; ?>
						<div class="flex justify-start items-start flex-col mb-5 md:mb-9 xl:mb-0">
							<h2 class="heading1 font-bold text-dark-blue mb-2 xl:mb-5 text-center font-noto capitalize leading-[normal]"><?= $title ?></h2>
							<div class="text-body-lg font-lato font-normal w-full mb-5 xl:mb-10 text-body-text"><?= $description ?></div>
							<a
								href="<?php echo home_url(); ?>"
								class="px-6 py-4 bg-brown-2 hover:bg-brown-1 text-white text-button font-lato font-medium"><?= $button_text ?>
							</a>
						</div>
					</div>
				</div>
			</main>

			<?php do_action('tailpress_content_end'); ?>

		</div>

		<?php do_action('tailpress_content_after'); ?>

		<?php do_action('vo_footer'); ?>

	</div>

	<?php wp_footer(); ?>

</body>

</html>