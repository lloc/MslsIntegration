<?php
/**
 * Language links from the Multisite Language Switcher.
 *
 * @package PloetnerLanguage
 */

declare(strict_types=1);

namespace lloc\PloetnerLanguage;

/**
 * Reads the sites (languages) of the network from the Multisite Language
 * Switcher and resolves the link to the current content in each of them.
 *
 * Works for any number of languages, in the order configured in MLS. The two
 * MLS entry points are injectable, so the class can be tested without MLS.
 */
class LanguageLinks {

	/**
	 * Returns the MLS blog collection, or null without MLS.
	 *
	 * @var callable(): ?\lloc\Msls\Blog\Collection
	 */
	private $collection;

	/**
	 * Returns the MLS options of the current content, or null without MLS.
	 *
	 * @var callable(): ?\lloc\Msls\Options\Options
	 */
	private $options;

	/**
	 * Constructor.
	 *
	 * @param (callable(): ?\lloc\Msls\Blog\Collection)|null $collection Source of the MLS blog collection (tests pass a fake).
	 * @param (callable(): ?\lloc\Msls\Options\Options)|null $options    Source of the MLS options of the current content.
	 */
	public function __construct( ?callable $collection = null, ?callable $options = null ) {
		$this->collection = $collection ?? static function (): ?\lloc\Msls\Blog\Collection {
			return function_exists( 'msls_blog_collection' ) ? msls_blog_collection() : null;
		};

		$this->options = $options ?? static function (): ?\lloc\Msls\Options\Options {
			return class_exists( '\lloc\Msls\Options\Options' ) ? \lloc\Msls\Options\Options::create() : null;
		};
	}

	/**
	 * Whether the Multisite Language Switcher API is available.
	 *
	 * @return bool
	 */
	public function available(): bool {
		return null !== ( $this->collection )() && null !== ( $this->options )();
	}

	/**
	 * One entry per language, in the order configured in MLS.
	 *
	 * The URL points to the translation of the current content when MLS knows
	 * one (`translated` is true), otherwise to the home page of that language's
	 * site, so switching always leads somewhere.
	 *
	 * @return array<int, array{code: string, name: string, locale: string, url: string, current: bool, translated: bool}>
	 */
	public function items(): array {
		$collection = ( $this->collection )();
		$options    = ( $this->options )();

		if ( null === $collection || null === $options ) {
			return array();
		}

		$items = array();

		foreach ( $collection->get_objects() as $blog ) {
			$url        = (string) $blog->get_url( $options );
			$translated = '' !== $url;

			if ( ! $translated ) {
				$url = get_home_url( (int) $blog->userblog_id, '/' );
			}

			$items[] = array(
				'code'       => strtoupper( (string) $blog->get_alpha2() ),
				'name'       => (string) $blog->get_description(),
				'locale'     => str_replace( '_', '-', (string) $blog->get_language() ),
				'url'        => $url,
				'current'    => (bool) $collection->is_current_blog( $blog ),
				'translated' => $translated,
			);
		}

		return $items;
	}

	/**
	 * The other languages that have a translation of the current content.
	 *
	 * For hints like "Also available in". Without a translation a language is
	 * left out here (the switcher still offers its home page).
	 *
	 * @return array<int, array{code: string, name: string, locale: string, url: string, current: bool, translated: bool}>
	 */
	public function translations(): array {
		return array_values(
			array_filter(
				$this->items(),
				static fn( array $item ): bool => ! $item['current'] && $item['translated']
			)
		);
	}
}
