<?php
/**
 * Signatures of the Multisite Language Switcher API this package uses.
 *
 * For static analysis only (phpstan.neon.dist scanFiles), never loaded.
 *
 * @package PloetnerLanguage
 */

namespace lloc\Msls\Blog {

	class Collection {

		/**
		 * @return array<int, Blog>
		 */
		public function get_objects(): array {
			return array();
		}

		public function is_current_blog( Blog $blog ): bool {
			return false;
		}
	}

	class Blog {

		public int $userblog_id = 0;

		public function get_url( \lloc\Msls\Options\Options $options ): string {
			return '';
		}

		public function get_alpha2(): string {
			return '';
		}

		public function get_description(): string {
			return '';
		}

		public function get_language(): string {
			return '';
		}
	}
}

namespace lloc\Msls\Options {

	class Options {

		public static function create(): Options {
			return new Options();
		}
	}
}

namespace {

	function msls_blog_collection(): \lloc\Msls\Blog\Collection {
		return new \lloc\Msls\Blog\Collection();
	}
}
