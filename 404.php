<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width">
	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">

	<?php wp_head();
	$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
	$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
	$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
	$buttonText = !empty(get_field('button-text')) ? get_field('button-text') : 'Your text here...';

	?>
</head>

<body <?php body_class('bg-white'); ?>>

	<?php do_action('tailpress_site_before'); ?>

	<div id="page" class="">

		<?php do_action('tailpress_header'); ?>

		<?php do_action('vo_header'); ?>

		<div id="content" class="site-content mt-[var(--header-height)]">

			<?php do_action('tailpress_content_start'); ?>

			<main>
				404 not found
				<div class="container-sm w-full h-[calc(100vh-150px)] flex items-center justify-between">
					<?php if ($image) : ?>
						<img class=" h-[500px] w-[625px] object-center object-cover " src="<?= $image['url'] ?>" alt="<?= $image['alt'] ?>" />
					<?php endif; ?>
					<div class="flex justify-start items-start flex-col gap-[20px]">
						<h2 class="heading1 font-bold text-dark-blue text-center font-noto "><?= $title ?></h2>
						<div class="text-body-lg font-lato font-normal w-full"><?= $description ?></div>
						<button class="px-[24px] py-[16px] bg-brown-2 text-white text-button font-lato font-medium"><?= $buttonText ?></button>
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