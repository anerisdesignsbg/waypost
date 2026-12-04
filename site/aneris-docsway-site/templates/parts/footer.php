<?php
/** Shared bottom of the product site's pages. */

defined( 'ABSPATH' ) || exit;

$docsway_site = Docsway_Site::config();
$docsway_base = isset( $docsway_base ) ? $docsway_base : '';
?>
<footer class="ads-footer">
	<div class="ads-wrap ads-footer__inner">
		<div class="ads-footer__brand">
			<a class="ads-brand ads-brand--dark" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( Docsway_Site::img( 'icon.svg' ) ); ?>" alt="" width="32" height="32">
				<span><span class="ads-brand__pre">Aneris</span> Docsway</span>
			</a>
			<p>A documentation plugin for WordPress by <a href="<?php echo esc_url( $docsway_site['company'] ); ?>">Aneris Designs</a>.</p>
		</div>
		<nav class="ads-footer__links" aria-label="Footer">
			<a href="<?php echo esc_url( $docsway_site['wporg'] ); ?>">WordPress.org</a>
			<a href="<?php echo esc_url( $docsway_site['demo'] ); ?>">Live demo and docs</a>
			<a href="<?php echo esc_url( $docsway_base . '#pricing' ); ?>">Pricing</a>
			<a href="<?php echo esc_url( $docsway_base . '#faq' ); ?>">FAQ</a>
			<a href="<?php echo esc_url( '' === $docsway_base ? '#contact' : add_query_arg( 'topic', 'affiliate', $docsway_base ) . '#contact' ); ?>" data-topic="affiliate">Affiliates</a>
			<a href="<?php echo esc_url( $docsway_base . '#contact' ); ?>">Contact</a>
			<a href="<?php echo esc_url( Docsway_Site::privacy_url() ); ?>">Privacy and terms</a>
		</nav>
		<p class="ads-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Aneris Designs</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
