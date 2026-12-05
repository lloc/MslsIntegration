<?php

declare(strict_types=1);

namespace lloc\PloetnerLanguageTests;

use Brain\Monkey;
use Brain\Monkey\Functions;
use lloc\PloetnerLanguage\LanguageLinks;
use PHPUnit\Framework\TestCase;

/**
 * @covers \lloc\PloetnerLanguage\LanguageLinks
 */
final class LanguageLinksTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	/**
	 * A fake MLS blog.
	 *
	 * @param int    $id          Blog ID.
	 * @param string $language    Locale.
	 * @param string $description Display name.
	 * @param string $url         Translation URL, empty without one.
	 */
	private static function blog( int $id, string $language, string $description, string $url ): object {
		return new class( $id, $language, $description, $url ) {
			public function __construct(
				public int $userblog_id,
				private string $language,
				private string $description,
				private string $url
			) {}

			public function get_url( object $options ): string {
				return $this->url;
			}

			public function get_alpha2(): string {
				return substr( $this->language, 0, 2 );
			}

			public function get_description(): string {
				return $this->description;
			}

			public function get_language(): string {
				return $this->language;
			}
		};
	}

	/**
	 * Three languages; German is current, Italian has no translation.
	 */
	private static function links(): LanguageLinks {
		$blogs = array(
			self::blog( 8, 'en_GB', 'English', 'https://msls.co/developer-docs/' ),
			self::blog( 10, 'de_DE', 'Deutsch', 'https://msls.co/de/developer-docs/' ),
			self::blog( 12, 'it_IT', 'Italiano', '' ),
		);

		$collection = new class( $blogs ) {
			/**
			 * @param array<int, object> $blogs
			 */
			public function __construct( private array $blogs ) {}

			/**
			 * @return array<int, object>
			 */
			public function get_objects(): array {
				return $this->blogs;
			}

			public function is_current_blog( object $blog ): bool {
				return 10 === $blog->userblog_id;
			}
		};

		return new LanguageLinks(
			static fn(): object => $collection,
			static fn(): object => new \stdClass()
		);
	}

	public function test_without_mls_there_are_no_items(): void {
		$links = new LanguageLinks();

		$this->assertFalse( $links->available() );
		$this->assertSame( array(), $links->items() );
		$this->assertSame( array(), $links->translations() );
	}

	public function test_without_options_there_are_no_items(): void {
		$links = new LanguageLinks( static fn(): object => new \stdClass(), static fn(): ?object => null );

		$this->assertFalse( $links->available() );
		$this->assertSame( array(), $links->items() );
	}

	public function test_items_follow_the_mls_order(): void {
		Functions\expect( 'get_home_url' )->once()->with( 12, '/' )->andReturn( 'https://msls.co/it/' );

		$links = self::links();

		$this->assertTrue( $links->available() );
		$this->assertSame(
			array(
				array(
					'code'       => 'EN',
					'name'       => 'English',
					'locale'     => 'en-GB',
					'url'        => 'https://msls.co/developer-docs/',
					'current'    => false,
					'translated' => true,
				),
				array(
					'code'       => 'DE',
					'name'       => 'Deutsch',
					'locale'     => 'de-DE',
					'url'        => 'https://msls.co/de/developer-docs/',
					'current'    => true,
					'translated' => true,
				),
				array(
					'code'       => 'IT',
					'name'       => 'Italiano',
					'locale'     => 'it-IT',
					'url'        => 'https://msls.co/it/',
					'current'    => false,
					'translated' => false,
				),
			),
			$links->items()
		);
	}

	public function test_translations_skip_the_current_and_untranslated_languages(): void {
		Functions\when( 'get_home_url' )->justReturn( 'https://msls.co/it/' );

		$translations = self::links()->translations();

		$this->assertCount( 1, $translations );
		$this->assertSame( 'EN', $translations[0]['code'] );
	}
}
