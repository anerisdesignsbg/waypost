<?php
/**
 * Privacy and terms page of the product site: who handles payments, what data is
 * collected and why, and the licence terms in plain English.
 */

defined( 'ABSPATH' ) || exit;

$docsway_base = home_url( '/' );
require DOCSWAY_SITE_DIR . 'templates/parts/header.php';

$docsway_email   = $docsway_site['privacy_email'];
$docsway_fs_sale = 'https://product.freemius.com/44694/aneris-docsway-pro/legal/terms-of-sale/';
$docsway_fs_eula = 'https://product.freemius.com/44694/aneris-docsway-pro/legal/eula/';
$docsway_link    = function ( $url, $text ) {
	return '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>';
};
$docsway_allowed = array( 'a' => array( 'href' => true ), 'strong' => array() );
?>

<main id="ads-main" class="ads-legal">
	<div class="ads-legal__hero">
		<div class="ads-wrap ads-wrap--narrow">
			<p class="ads-kicker ads-kicker--light">Legal</p>
			<h1>Privacy and terms</h1>
			<p>How we handle your data on this site and when you buy Docsway Pro, in plain English. Last updated <?php echo esc_html( $docsway_site['privacy_updated'] ); ?>.</p>
		</div>
	</div>

	<div class="ads-wrap ads-wrap--narrow ads-legal__body">

		<div class="ads-legal__summary">
			<h2>The short version</h2>
			<ul>
				<li>Payments for Docsway Pro are handled by <strong>Freemius</strong>, our reseller. We never see your card details.</li>
				<li>We get your name, email and licence details so we can send updates and help you.</li>
				<li>This site has no advertising or analytics tracking.</li>
				<li>The free plugin sends nothing to us.</li>
				<li>Ask us any time to see or delete your data.</li>
			</ul>
		</div>

		<nav class="ads-legal__toc" aria-label="On this page">
			<a href="#who">Who we are</a>
			<a href="#payments">Buying Docsway Pro</a>
			<a href="#plugin">Data from the plugins</a>
			<a href="#site">This website</a>
			<a href="#rights">Your rights</a>
			<a href="#terms">Licence terms</a>
			<a href="#refunds">Refunds</a>
		</nav>

		<section id="who">
			<h2>Who we are</h2>
			<p>Aneris Docsway is made by <?php echo wp_kses( $docsway_link( $docsway_site['company'], 'Aneris Designs' ), $docsway_allowed ); ?>. In this page, "we" and "us" means Aneris Designs. For any question about your data, email <?php echo wp_kses( $docsway_link( 'mailto:' . $docsway_email, $docsway_email ), $docsway_allowed ); ?>.</p>
		</section>

		<section id="payments">
			<h2>Buying Docsway Pro</h2>
			<p>Docsway Pro is sold through <strong>Freemius</strong>, which acts as our reseller and merchant of record. That means:</p>
			<ul>
				<li>Freemius is the seller of record for your purchase. It takes the payment, adds and pays sales tax or VAT, issues invoices, and handles refunds and chargebacks.</li>
				<li>Your payment details go straight to Freemius and its payment providers. We never see or store your card number.</li>
				<li>Freemius's <?php echo wp_kses( $docsway_link( 'https://freemius.com/privacy/', 'privacy policy' ), $docsway_allowed ); ?> and <?php echo wp_kses( $docsway_link( $docsway_fs_sale, 'terms of sale' ), $docsway_allowed ); ?> apply to the purchase, as well as this page.</li>
			</ul>
			<p>Freemius shares with us your name, email address, country, the plan you bought and the state of your licence and payments. We use this only to deliver Docsway Pro, send licence and update emails, answer support requests and keep our accounts.</p>
		</section>

		<section id="plugin">
			<h2>Data from the plugins</h2>
			<h3>Aneris Docsway (free)</h3>
			<p>The free plugin sends nothing to us or to anyone else. Its search insights and page feedback are stored in your own WordPress database and only show the words searched, how many results they found and the yes / no votes. You can turn them off and clear them in the plugin's settings.</p>
			<h3>Docsway Pro</h3>
			<p>When you activate a licence, Docsway Pro uses the Freemius software built into it to check the licence and deliver updates. To do that it sends Freemius your site's address and name, your licence key, the name and email address of the WordPress user who activates it, and the versions of WordPress, PHP and Docsway Pro. It does not send your pages, your visitors' data or their searches.</p>
		</section>

		<section id="site">
			<h2>This website</h2>
			<ul>
				<li><strong>No tracking.</strong> We do not use advertising or analytics cookies here. Our web host keeps standard server logs (such as IP address, browser and pages requested) to keep the site secure and working.</li>
				<li><strong>Contact form.</strong> When you send a message we receive your name, email, website if you give one, and your message, by email. It is not stored in the site's database. We keep the email as long as we need it to deal with your request. To stop spam, the site remembers a scrambled form of your IP address for one hour.</li>
				<li><strong>Live demo.</strong> The <?php echo wp_kses( $docsway_link( $docsway_site['demo'], 'demo site' ), $docsway_allowed ); ?> stores the style you pick in a cookie for 30 days, and records the words searched there without anything that identifies you.</li>
				<li><strong>Buy buttons</strong> take you to Freemius's checkout, where Freemius's own policies apply.</li>
			</ul>
		</section>

		<section id="rights">
			<h2>Your rights</h2>
			<p>You can ask us to show you the personal data we hold about you, correct it, or delete it, and you can object to how we use it. Email <?php echo wp_kses( $docsway_link( 'mailto:' . $docsway_email, $docsway_email ), $docsway_allowed ); ?> and we will reply within 30 days. Records we must keep by law, such as payment records held by Freemius, may be kept for as long as the law requires. If you are unhappy with how we handle your data, you can also complain to your local data protection authority.</p>
		</section>

		<section id="terms">
			<h2>Licence terms</h2>
			<ul>
				<li><strong>The software.</strong> Aneris Docsway and Docsway Pro are licensed under the GNU General Public License, version 2 or later, like WordPress itself.</li>
				<li><strong>Your Pro licence</strong> gives you updates and support for the number of sites on your plan: for one year with a yearly plan, renewing each year unless you cancel, or for as long as Docsway Pro is sold with a lifetime plan.</li>
				<li><strong>If a yearly licence ends,</strong> Docsway Pro keeps working. Only updates and support stop until you renew.</li>
				<li><strong>Use it fairly.</strong> One licence key per plan. Please do not share keys publicly or resell them.</li>
				<li><strong>No guarantees.</strong> We work hard to make Docsway reliable, but it is provided as it is, and we cannot be responsible for losses from using it. Keep backups of your site.</li>
			</ul>
			<p>The full <?php echo wp_kses( $docsway_link( $docsway_fs_eula, 'licence agreement' ), $docsway_allowed ); ?> and <?php echo wp_kses( $docsway_link( $docsway_fs_sale, 'terms of sale' ), $docsway_allowed ); ?> are on Freemius.</p>
		</section>

		<section id="refunds">
			<h2>Refunds</h2>
			<p>If Docsway Pro is not right for you, ask within 30 days of buying for a full refund. Reply to your purchase email, use the <?php echo wp_kses( $docsway_link( $docsway_base . '#contact', 'contact form' ), $docsway_allowed ); ?>, or ask Freemius directly.</p>
		</section>

		<section>
			<h2>Changes to this page</h2>
			<p>If we change how we handle data, we will update this page and the date at the top. For important changes, we will also email Docsway Pro customers.</p>
		</section>

	</div>
</main>

<?php
require DOCSWAY_SITE_DIR . 'templates/parts/footer.php';
