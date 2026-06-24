<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<!-- Google Tag Manager -->
	<script>
		(function(w, d, s, l, i) {
			w[l] = w[l] || [];
			w[l].push({
				'gtm.start': new Date().getTime(),
				event: 'gtm.js'
			});
			var f = d.getElementsByTagName(s)[0],
				j = d.createElement(s),
				dl = l != 'dataLayer' ? '&l=' + l : '';
			j.async = true;
			j.src =
				'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
			f.parentNode.insertBefore(j, f);
		})(window, document, 'script', 'dataLayer', 'GTM-MBP2GHGB');
	</script>
	<!-- End Google Tag Manager -->
	<meta name="baidu-site-verification" content="codeva-iZ4xN3DwDG" />
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
	<link rel="alternate" hreflang="en" href=" https://jenniferleeandco.com/en/" />
	<link rel="alternate" hreflang="zh-cn" href=" https://jenniferleeandco.com/cn/" />
	<link rel="alternate" hreflang="zh-hk" href=" https://jenniferleeandco.com/" />
	<link rel="alternate" hreflang="x-default" href=" https://jenniferleeandco.com/" />

	<?php wp_head(); ?>
</head>

<body <?php body_class('bg-white'); ?>>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MBP2GHGB"
			height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

	<?php do_action('tailpress_site_before'); ?>

	<div id="page" class="min-h-screen flex flex-col <?= is_front_page() ? 'main-home' : '' ?>">

		<?php do_action('tailpress_header'); ?>

		<?php do_action('vo_header'); ?>

		<div id="content" class="site-content <?= !is_front_page() ? '' : '' ?>">

			<?php if (is_front_page()) { ?>
				<!-- Start introduction -->

				<!-- End introduction -->
			<?php } ?>

			<?php do_action('tailpress_content_start'); ?>

			<main>