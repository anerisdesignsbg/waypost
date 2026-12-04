<?php
/**
 * Shared top of the product site's pages: the document head and the header bar.
 * $docsway_base is '' on the landing page and the home address on other pages,
 * so the menu's section links work from both.
 */

defined( 'ABSPATH' ) || exit;

$docsway_site = Docsway_Site::config();
$docsway_base = isset( $docsway_base ) ? $docsway_base : '';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ads-body' ); ?>>
<?php wp_body_open(); ?>
<a class="ads-skip" href="#ads-main">Skip to content</a>

<header class="ads-header" id="ads-top">
	<div class="ads-wrap ads-header__inner">
		<a class="ads-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( Docsway_Site::img( 'icon.svg' ) ); ?>" alt="" width="36" height="36">
			<span><span class="ads-brand__pre">Aneris</span> Docsway</span>
		</a>
		<button class="ads-nav-toggle" type="button" aria-expanded="false" aria-controls="ads-nav">
			<span class="screen-reader-text">Menu</span><span class="ads-burger" aria-hidden="true"></span>
		</button>
		<nav class="ads-nav" id="ads-nav" aria-label="Main">
			<a href="<?php echo esc_url( $docsway_base . '#features' ); ?>">Features</a>
			<a href="<?php echo esc_url( $docsway_base . '#how' ); ?>">How it works</a>
			<a href="<?php echo esc_url( $docsway_base . '#pricing' ); ?>">Pricing</a>
			<a href="<?php echo esc_url( $docsway_base . '#faq' ); ?>">FAQ</a>
			<a href="<?php echo esc_url( $docsway_base . '#contact' ); ?>">Contact</a>
			<a href="<?php echo esc_url( $docsway_site['demo'] ); ?>">Live demo</a>
			<a class="ads-btn ads-btn--small ads-btn--light" href="<?php echo esc_url( $docsway_site['wporg'] ); ?>">Download free</a>
		</nav>
	</div>
</header>
