<?php

declare(strict_types=1);

namespace lloc\PloetnerLanguageTests;

use Brain\Monkey;
use Brain\Monkey\Actions;
use Brain\Monkey\Functions;
use lloc\PloetnerLanguage\Assets;
use PHPUnit\Framework\TestCase;

/**
 * @covers \lloc\PloetnerLanguage\Assets
 */
final class AssetsTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
	}

	protected function tearDown(): void {
		$this->addToAssertionCount( \Mockery::getContainer()->mockery_getExpectationCount() );
		Monkey\tearDown();
		parent::tearDown();
	}

	public function test_register_hooks_init_once(): void {
		Assets::register();
		$this->assertSame( 10, has_action( 'init', array( Assets::class, 'register_assets' ) ) );

		Actions\expectAdded( 'init' )->never();
		Assets::register();
	}

	public function test_register_assets_uses_the_shared_handle(): void {
		Functions\expect( 'plugins_url' )
			->twice()
			->andReturnUsing( static fn( string $file ): string => 'https://example.test/vendor/lloc/ploetner-language/' . $file );

		Functions\expect( 'wp_register_script' )
			->once()
			->with(
				Assets::HANDLE,
				'https://example.test/vendor/lloc/ploetner-language/assets/language-switcher.js',
				array(),
				\Mockery::type( 'string' ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);

		Functions\expect( 'wp_register_style' )
			->once()
			->with(
				Assets::HANDLE,
				'https://example.test/vendor/lloc/ploetner-language/assets/language-switcher.css',
				array(),
				\Mockery::type( 'string' )
			);

		Assets::register_assets();
	}

	public function test_enqueue_loads_script_and_style(): void {
		Functions\expect( 'wp_enqueue_script' )->once()->with( Assets::HANDLE );
		Functions\expect( 'wp_enqueue_style' )->once()->with( Assets::HANDLE );

		Assets::enqueue();
	}

	public function test_package_files_exist(): void {
		$this->assertFileExists( Assets::path( 'assets/language-switcher.js' ) );
		$this->assertFileExists( Assets::path( '/assets/language-switcher.css' ) );
	}
}
