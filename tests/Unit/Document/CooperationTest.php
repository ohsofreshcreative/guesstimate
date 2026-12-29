<?php

namespace {
	if (! function_exists('sanitize_text_field')) {
		function sanitize_text_field($text) { return trim(strip_tags((string) $text)); }
	}

	if (! function_exists('sanitize_textarea_field')) {
		function sanitize_textarea_field($text) { return trim(strip_tags((string) $text)); }
	}
}

namespace Tests\Unit\Document {

	use App\Guesstimate\Document\Cooperation;
	use App\Guesstimate\Document\Pages;
	use PHPUnit\Framework\TestCase;

	/**
	 * Strona „Perspektywa dalszej współpracy”: obszary w stałej kolejności, statusy, branże ze wzoru.
	 */
	class CooperationTest extends TestCase
	{
		public function test_new_offer_gets_first_industry_and_default_statuses(): void
		{
			$data = Cooperation::initial(Cooperation::template([]));

			$this->assertSame('Ogólna', $data['industry']);
			$this->assertSame(array_keys(Cooperation::AREAS), array_keys($data['areas']));
			$this->assertSame(['build' => 'scope', 'care' => 'potential', 'grow' => 'potential', 'transform' => 'potential'], array_map(fn ($area) => $area['status'], $data['areas']));
			$this->assertSame(Cooperation::DEFAULTS['note'], $data['note']);
		}

		public function test_template_without_industries_falls_back_to_defaults(): void
		{
			$template = Cooperation::template(['cooperation' => ['industries' => [], 'note' => 'Zdanie']]);

			$this->assertSame('Zdanie', $template['note']);
			$this->assertSame(array_column(Cooperation::DEFAULTS['industries'], 'name'), array_column($template['industries'], 'name'));
		}

		public function test_normalize_keeps_area_order_and_fixes_unknown_status(): void
		{
			// MySQL sortuje klucze JSON: kolejność obszarów zawsze z kodu.
			$data = Cooperation::normalize(['areas' => [
				'transform' => ['text' => 'ERP', 'status' => 'recommended'],
				'build' => ['text' => 'Strona', 'status' => 'nieznany'],
			]]);

			$this->assertSame(array_keys(Cooperation::AREAS), array_keys($data['areas']));
			$this->assertSame('scope', $data['areas']['build']['status']);
			$this->assertSame('recommended', $data['areas']['transform']['status']);
			$this->assertSame('', $data['areas']['care']['text']);
		}

		public function test_validate_requires_known_status(): void
		{
			$result = Cooperation::validate(['industry' => 'Producent', 'areas' => [
				'build' => ['text' => ' Katalog ', 'status' => 'scope'],
				'care' => ['text' => 'Opieka', 'status' => 'zly'],
			]]);

			$this->assertArrayHasKey('areas.care.status', $result['errors']);
			$this->assertArrayHasKey('areas.grow.status', $result['errors']);
			$this->assertArrayNotHasKey('areas.build.status', $result['errors']);
			$this->assertSame('Katalog', $result['data']['areas']['build']['text']);
			$this->assertSame('Producent', $result['data']['industry']);
		}

		public function test_present_splits_points_and_skips_empty_areas(): void
		{
			$view = Cooperation::present(['areas' => [
				'build' => ['text' => "Strona\n\n  Katalog produktów ", 'status' => 'scope'],
				'care' => ['text' => " \n ", 'status' => 'recommended'],
				'grow' => ['text' => 'Konfigurator', 'status' => 'potential'],
				'transform' => ['text' => 'ERP', 'status' => 'recommended'],
			]]);

			$this->assertSame(['build', 'grow', 'transform'], array_column($view['areas'], 'key'));
			$this->assertSame(['Strona', 'Katalog produktów'], $view['areas'][0]['points']);
			// Numer filaru jest stały, także gdy wcześniejszy obszar jest pominięty.
			$this->assertSame(['01', '03', '04'], array_column($view['areas'], 'number'));
			$this->assertSame('Rekomendowany obszar współpracy', $view['areas'][2]['status_label']);
		}

		public function test_page_is_optional_and_never_split(): void
		{
			$this->assertContains('cooperation', Pages::OPTIONAL);
			$this->assertContains('cooperation', Pages::SCALE);
			$this->assertTrue(Pages::hasHtml('cooperation'));
			$this->assertArrayNotHasKey('cooperation', Pages::base(true));
		}

		public function test_page_added_later_takes_its_place_in_saved_order(): void
		{
			$pages = array_fill_keys(array_keys(Pages::TYPES), []) + ['extra_1' => ['type' => 'custom']];
			$saved = ['cover', 'situation', 'solution', 'pricing', 'extras', 'references', 'next_steps', 'extra_1', 'contact'];

			$this->assertSame(['cover', 'situation', 'solution', 'pricing', 'extras', 'references', 'cooperation', 'next_steps', 'extra_1', 'contact'], Pages::order($pages, $saved));
		}
	}
}
