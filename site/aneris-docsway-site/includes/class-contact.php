<?php
/**
 * The contact form on the landing page. Messages are emailed to the site's admin
 * address (or the contact_email in Docsway_Site::config()), with Reply-To set to
 * the sender. Spam is kept out the same way as on anerisdesigns.co: a hidden field
 * people never fill in, a minimum time on the page and a limit per visitor.
 *
 * There is no nonce on purpose: the page is public and may be cached, and a stale
 * nonce would block real visitors. Nothing here changes data on the site.
 */

defined( 'ABSPATH' ) || exit;

class Docsway_Site_Contact {

	const ACTION = 'docsway_site_contact';

	/** Value => label for the "What is it about?" list. */
	public static function topics() {
		return array(
			'question'  => 'A question about Docsway',
			'pro'       => 'Buying Docsway Pro',
			'agency'    => 'Agency licences',
			'affiliate' => 'Joining the affiliate programme',
			'support'   => 'Help with Docsway Pro',
			'other'     => 'Something else',
		);
	}

	public static function init() {
		add_action( 'admin_post_nopriv_' . self::ACTION, array( __CLASS__, 'handle' ) );
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'handle' ) );
	}

	/** Where messages go. */
	public static function recipient() {
		$to = Docsway_Site::config()['contact_email'];
		return is_email( $to ) ? $to : get_option( 'admin_email' );
	}

	public static function handle() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- public contact form, see the class comment.
		$post  = wp_unslash( $_POST );
		$ajax  = ! empty( $post['ajax'] );
		$field = function ( $key, $max ) use ( $post ) {
			$value = isset( $post[ $key ] ) && is_string( $post[ $key ] ) ? $post[ $key ] : '';
			return mb_substr( trim( $value ), 0, $max );
		};
		// phpcs:enable

		$name    = sanitize_text_field( $field( 'name', 100 ) );
		$email   = sanitize_email( $field( 'email', 200 ) );
		$site    = esc_url_raw( $field( 'site', 200 ) );
		$topic   = sanitize_key( $field( 'topic', 20 ) );
		$message = sanitize_textarea_field( $field( 'message', 5000 ) );
		$trap    = $field( 'ads_company', 200 );
		$started = (int) $field( 'ads_ts', 20 );
		$topics  = self::topics();

		$result = 'sent';
		if ( '' !== $trap || ! $started || time() - $started < 3 ) {
			// Looks like a bot: pretend it worked and send nothing.
			$result = 'sent';
			$name   = '';
		} elseif ( '' === $name || ! is_email( $email ) || '' === $message ) {
			$result = 'missing';
		} elseif ( self::too_many() ) {
			$result = 'busy';
		} else {
			$label   = isset( $topics[ $topic ] ) ? $topics[ $topic ] : $topics['other'];
			$subject = sprintf( '[Aneris Docsway] %s: %s', $label, $name );
			$body    = "Name: {$name}\nEmail: {$email}\n";
			$body   .= $site ? "Website: {$site}\n" : '';
			$body   .= "About: {$label}\n\n{$message}\n\n--\nSent from the contact form on " . home_url( '/' ) . "\n";
			$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>', '"' ), '', $name ) . ' <' . $email . '>' );
			$result  = wp_mail( self::recipient(), $subject, $body, $headers ) ? 'sent' : 'failed';
		}

		if ( $ajax ) {
			wp_send_json( array( 'result' => $result ), 'sent' === $result ? 200 : 400 );
		}
		wp_safe_redirect( add_query_arg( 'contact', $result, home_url( '/' ) ) . '#contact', 303 );
		exit;
	}

	/** At most five messages an hour from one visitor. */
	private static function too_many() {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key = 'docsway_site_contact_' . md5( $ip );
		$n   = (int) get_transient( $key );
		if ( $n >= 5 ) {
			return true;
		}
		set_transient( $key, $n + 1, HOUR_IN_SECONDS );
		return false;
	}

	/** The message shown after sending without JavaScript, and by the script. */
	public static function messages() {
		return array(
			'sent'    => 'Thanks, your message is on its way. We usually reply within one working day.',
			'missing' => 'Please fill in your name, a valid email address and a message.',
			'busy'    => 'You have sent several messages in a short time. Please try again in an hour.',
			'failed'  => 'Sorry, the message could not be sent. Please try again in a moment.',
		);
	}
}
