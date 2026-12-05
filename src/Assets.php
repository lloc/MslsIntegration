<?php
/**
 * Script and base styles of the language switcher.
 *
 * @package PloetnerLanguage
 */

declare(strict_types=1);

namespace lloc\PloetnerLanguage;

/**
 * Registers the switcher script and its base styles under one shared handle.
 *
 * The files ship with this package. URLs are built with plugins_url(), so the
 * package has to live inside a plugin (its vendor/ folder). When several
 * plugins bundle it, the first registration wins and the others reuse it.
 */
class Assets {

	public const HANDLE = 'ploetner-language-switcher';

	/**
	 * Register on `init` (front end and editor).
	 *
	 * @return void
	 */
	public static function register(): void {
		if ( false === has_action( 'init', array( self::class, 'register_assets' ) ) ) {
			add_action( 'init', array( self::class, 'register_assets' ) );
		}
	}

	/**
	 * Register script and style. Safe to call more than once.
	 *
	 * @return void
	 */
	public static function register_assets(): void {
		wp_register_script(
			self::HANDLE,
			self::url( 'assets/language-switcher.js' ),
			array(),
			self::version( 'assets/language-switcher.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_register_style(
			self::HANDLE,
			self::url( 'assets/language-switcher.css' ),
			array(),
			self::version( 'assets/language-switcher.css' )
		);
	}

	/**
	 * Enqueue both, for example from a block's render callback.
	 *
	 * @return void
	 */
	public static function enqueue(): void {
		wp_enqueue_script( self::HANDLE );
		wp_enqueue_style( self::HANDLE );
	}

	/**
	 * Absolute path of a package file.
	 *
	 * @param string $file Path relative to the package root.
	 *
	 * @return string
	 */
	public static function path( string $file ): string {
		return dirname( __DIR__ ) . '/' . ltrim( $file, '/' );
	}

	/**
	 * URL of a package file.
	 *
	 * @param string $file Path relative to the package root.
	 *
	 * @return non-empty-string|false False when WordPress cannot build one.
	 */
	private static function url( string $file ): string|false {
		$url = plugins_url( ltrim( $file, '/' ), self::path( 'composer.json' ) );

		return '' !== $url ? $url : false;
	}

	/**
	 * Cache-busting version: the file's modification time.
	 *
	 * @param string $file Path relative to the package root.
	 *
	 * @return string|false False lets WordPress use its own version.
	 */
	private static function version( string $file ): string|false {
		$time = @filemtime( self::path( $file ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- missing file is fine.

		return false === $time ? false : (string) $time;
	}
}
