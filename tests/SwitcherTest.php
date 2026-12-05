<?php

declare(strict_types=1);

namespace lloc\PloetnerLanguageTests;

use Brain\Monkey;
use Brain\Monkey\Functions;
use lloc\PloetnerLanguage\Switcher;
use PHPUnit\Framework\TestCase;

/**
 * @covers \lloc\PloetnerLanguage\Switcher
 */
final class SwitcherTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\stubEscapeFunctions();
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	/**
	 * One language entry.
	 *
	 * @param string $code    Two-letter code.
	 * @param string $name    Display name.
	 * @param string $locale  BCP 47 locale.
	 * @param bool   $current Whether it is the current language.
	 *
	 * @return array{code: string, name: string, locale: string, url: string, current: bool}
	 */
	private static function item( string $code, string $name, string $locale, bool $current = false ): array {
		return array(
			'code'    => $code,
			'name'    => $name,
			'locale'  => $locale,
			'url'     => 'https://msls.co/' . strtolower( $code ) . '/',
			'current' => $current,
		);
	}

	public function test_one_language_renders_nothing(): void {
		$this->assertSame( '', Switcher::markup( array( self::item( 'EN', 'English', 'en-GB', true ) ), 'Choose language' ) );
		$this->assertSame( '', Switcher::markup( array(), 'Choose language' ) );
	}

	public function test_markup_lists_every_language(): void {
		$html = Switcher::markup(
			array(
				self::item( 'EN', 'English', 'en-GB' ),
				self::item( 'DE', 'Deutsch', 'de-DE', true ),
				self::item( 'IT', 'Italiano', 'it-IT' ),
				self::item( 'FR', 'Français', 'fr-FR' ),
			),
			'Choose language'
		);

		$this->assertStringStartsWith( '<details class="ploetner-lang">', $html );
		$this->assertStringContainsString( 'aria-label="Choose language"', $html );
		$this->assertSame( 4, substr_count( $html, '<li>' ) );
		$this->assertSame( 1, substr_count( $html, 'aria-current="true"' ) );
		$this->assertStringContainsString( 'hreflang="de-DE" lang="de-DE" aria-current="true"><span class="ploetner-lang__code">DE</span> Deutsch', $html );
		$this->assertStringContainsString( 'hreflang="fr-FR" lang="fr-FR"><span class="ploetner-lang__code">FR</span> Français', $html );
	}

	public function test_values_are_escaped(): void {
		Functions\when( 'esc_html' )->alias( static fn( string $text ): string => htmlspecialchars( $text, ENT_QUOTES ) );
		Functions\when( 'esc_attr' )->alias( static fn( string $text ): string => htmlspecialchars( $text, ENT_QUOTES ) );

		$html = Switcher::markup(
			array(
				self::item( 'EN', '<b>English</b>', 'en-GB' ),
				self::item( 'DE', 'Deutsch', 'de-DE' ),
			),
			'Sprache "wählen"'
		);

		$this->assertStringContainsString( '&lt;b&gt;English&lt;/b&gt;', $html );
		$this->assertStringContainsString( 'aria-label="Sprache &quot;wählen&quot;"', $html );
	}

	public function test_globe_is_decorative(): void {
		$this->assertStringContainsString( 'aria-hidden="true"', Switcher::globe() );
	}
}
