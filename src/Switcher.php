<?php
/**
 * Markup of the language switcher.
 *
 * @package PloetnerLanguage
 */

declare(strict_types=1);

namespace lloc\PloetnerLanguage;

/**
 * A minimal globe that opens the list of languages. Built on <details>, so it
 * works without JavaScript; the script in assets/ only closes it on outside
 * click or Escape. The list scales to any number of languages.
 *
 * Classes (`ploetner-lang*`) are shared by every Ploetner site. The base
 * styles live in assets/language-switcher.css, brand plugins add their own.
 */
class Switcher {

	/**
	 * Build the switcher markup.
	 *
	 * Returns an empty string with fewer than two languages: there is nothing
	 * to switch to.
	 *
	 * @param array<int, array{code: string, name: string, locale: string, url: string, current: bool}> $items Language entries, see LanguageLinks::items().
	 * @param string                                                                                    $label Accessible name of the toggle, translated by the caller.
	 *
	 * @return string
	 */
	public static function markup( array $items, string $label ): string {
		if ( count( $items ) < 2 ) {
			return '';
		}

		$label = esc_attr( $label );
		$icon  = self::globe();

		$list = '';
		foreach ( $items as $item ) {
			$list .= sprintf(
				'<li><a href="%1$s" hreflang="%2$s" lang="%2$s"%3$s><span class="ploetner-lang__code">%4$s</span> %5$s</a></li>',
				esc_url( $item['url'] ),
				esc_attr( $item['locale'] ),
				$item['current'] ? ' aria-current="true"' : '',
				esc_html( $item['code'] ),
				esc_html( $item['name'] )
			);
		}

		return <<<HTML
<details class="ploetner-lang">
<summary class="ploetner-lang__toggle" aria-label="{$label}" title="{$label}">{$icon}</summary>
<ul class="ploetner-lang__list">{$list}</ul>
</details>
HTML;
	}

	/**
	 * Minimal globe icon (inline SVG, inherits the text colour).
	 *
	 * @return string
	 */
	public static function globe(): string {
		return '<svg class="ploetner-lang__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false">'
			. '<circle cx="12" cy="12" r="9"/>'
			. '<ellipse cx="12" cy="12" rx="4" ry="9"/>'
			. '<path d="M3 12h18M4.5 7.5h15M4.5 16.5h15"/>'
			. '</svg>';
	}
}
