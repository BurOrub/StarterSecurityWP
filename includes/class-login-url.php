<?php
/**
 * Indirizzo di accesso personalizzato: con una parola scelta nelle impostazioni (es. "entra") il login si apre solo su
 * sito.it/entra. wp-login.php e /wp-admin/ per chi non è collegato rispondono "pagina non trovata".
 * Se ci si chiude fuori: rinominare la cartella del plugin (FTP o pannello dell'hosting) riporta wp-login.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Starter_Security_Login_Url {

	/** Parole che non si possono usare: sono già indirizzi di WordPress. */
	const RESERVED = array( 'wp-admin', 'wp-login', 'wp-login-php', 'login', 'admin', 'dashboard', 'wp-json', 'feed', 'wp-content', 'wp-includes' );

	private static $mode = '';

	public static function init() {
		if ( '' === self::slug() ) {
			return;
		}

		add_action( 'plugins_loaded', array( __CLASS__, 'detect' ), 9999 );
		add_action( 'wp_loaded', array( __CLASS__, 'serve' ), 1 );

		foreach ( array( 'site_url', 'network_site_url', 'wp_redirect' ) as $hook ) {
			add_filter( $hook, array( __CLASS__, 'rewrite' ), 10, 1 );
		}
	}

	public static function slug() {
		return (string) Starter_Security::opts()['login_slug'];
	}

	/** Parola pulita e non riservata, oppure '' (funzione spenta). */
	public static function sanitize( $value ) {
		$value = sanitize_title( (string) $value );

		return in_array( $value, self::RESERVED, true ) ? '' : $value;
	}

	/** Il nuovo indirizzo di accesso (con permalink semplici: sito.it/?entra). */
	public static function url() {
		return get_option( 'permalink_structure' ) ? home_url( '/' . self::slug() ) : home_url( '/?' . self::slug() );
	}

	/** Ogni link a wp-login.php (login, logout, password dimenticata, email) diventa il nuovo indirizzo, con gli stessi parametri. */
	public static function rewrite( $url ) {
		if ( ! is_string( $url ) || false === strpos( $url, 'wp-login.php' ) ) {
			return $url;
		}

		$query = (string) wp_parse_url( $url, PHP_URL_QUERY );
		$base  = self::url();

		return '' === $query ? $base : $base . ( false === strpos( $base, '?' ) ? '?' : '&' ) . $query;
	}

	public static function detect() {
		$home = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
		$path = untrailingslashit( strtolower( rawurldecode( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- solo confronto.
		$slug = self::slug();

		if ( $path === $home . '/' . $slug || ( ! get_option( 'permalink_structure' ) && isset( $_GET[ $slug ] ) && in_array( $path, array( $home, $home . '/index.php' ), true ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			self::$mode = 'login';
		} elseif ( preg_match( '#/wp-login\.php$#', $path ) && 'postpass' !== ( $_GET['action'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- il modulo delle pagine con password resta.
			self::$mode = 'hide';
		} elseif ( 0 === strpos( $path, $home . '/wp-admin' ) && ! preg_match( '#/(admin-ajax|admin-post)\.php$#', $path ) && ! is_user_logged_in() && ! wp_doing_cron() ) {
			self::$mode = 'hide';
		}
	}

	public static function serve() {
		if ( 'login' === self::$mode ) {
			global $pagenow, $error, $interim_login, $action, $user_login; // wp-login.php le usa come variabili globali.
			$pagenow = 'wp-login.php'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Turnstile e WordPress riconoscono la pagina di accesso da qui.
			require_once ABSPATH . 'wp-login.php';
			exit;
		}

		if ( 'hide' === self::$mode ) {
			nocache_headers();
			wp_safe_redirect( home_url( '/404' ) ); // Pagina inesistente: risponde la 404 del tema, senza nominare il login.
			exit;
		}
	}
}
