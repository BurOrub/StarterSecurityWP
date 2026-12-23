<?php
/**
 * Impostazioni condivise e utilità (IP del visitatore, contatori a finestra).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Starter_Security {

	const OPTION = 'starter_security';

	/** Valori predefiniti: tutto attivo tranne HSTS; la CSP parte in solo report. */
	public static function defaults() {
		return array(
			'headers'     => 1,
			'hsts'        => 0,
			'csp'         => 'report',
			'xmlrpc'      => 1,
			'version'     => 1,
			'users'       => 1,
			'login_msg'   => 1,
			'login_limit' => 1,
			'file_edit'   => 1,
			'uploads'     => 1,
			'rate_limit'  => 1,
			'ip_header'   => 'REMOTE_ADDR',
			'login_slug'  => '', // Vuoto = si entra da wp-login.php come sempre.
		);
	}

	public static function opts() {
		$saved = get_option( self::OPTION, array() );

		return wp_parse_args( is_array( $saved ) ? $saved : array(), self::defaults() );
	}

	public static function on( $key ) {
		return ! empty( self::opts()[ $key ] );
	}

	/** IP del visitatore. Dietro proxy/Cloudflare si sceglie l'intestazione nelle impostazioni. */
	public static function ip() {
		$header = self::opts()['ip_header'];
		$allowed = array( 'REMOTE_ADDR', 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR' );

		if ( ! in_array( $header, $allowed, true ) ) {
			$header = 'REMOTE_ADDR';
		}

		$raw = isset( $_SERVER[ $header ] ) ? sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) ) : '';

		// X-Forwarded-For può contenere più indirizzi: ogni proxy aggiunge in fondo quello che ha visto, i primi li può scrivere chiunque.
		// Vale quindi l'ultimo indirizzo pubblico (quelli privati sono dei proxy interni).
		$list = array_filter( array_map( static function ( $item ) {
			return filter_var( trim( $item ), FILTER_VALIDATE_IP );
		}, explode( ',', $raw ) ) );
		$open = array_filter( $list, static function ( $item ) {
			return filter_var( $item, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );
		} );
		$ip   = $open ? end( $open ) : end( $list );

		if ( ! $ip && 'REMOTE_ADDR' !== $header ) {
			$ip = filter_var( isset( $_SERVER['REMOTE_ADDR'] ) ? wp_unslash( $_SERVER['REMOTE_ADDR'] ) : '', FILTER_VALIDATE_IP );
		}

		return $ip ? $ip : '0.0.0.0';
	}

	/** Indirizzo usato nei contatori: di un IPv6 conta la rete (/64), perché chi ne ha una può cambiare indirizzo a ogni richiesta. */
	public static function client() {
		$ip     = self::ip();
		$packed = filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ? inet_pton( $ip ) : false;

		if ( ! $packed || 0 === strpos( $packed, str_repeat( "\0", 10 ) . "\xff\xff" ) ) {
			return $ip; // IPv4, anche scritto come ::ffff:1.2.3.4.
		}

		return bin2hex( substr( $packed, 0, 8 ) );
	}

	/** Contatore a finestra fissa: restituisce il numero di richieste nella finestra corrente (già incrementato). */
	public static function hit( $bucket, $window ) {
		$key  = 'ss_' . md5( $bucket . '|' . self::client() );
		$data = get_transient( $key );
		$now  = time();

		if ( ! is_array( $data ) || $now - (int) $data['t'] >= $window ) {
			$data = array(
				'n' => 0,
				't' => $now,
			);
		}

		++$data['n'];
		set_transient( $key, $data, max( 1, $window - ( $now - (int) $data['t'] ) ) );

		return $data['n'];
	}
}
