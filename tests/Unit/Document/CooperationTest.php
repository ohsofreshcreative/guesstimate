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
	 * Strona „Perspektywa dalszej współpracy”: dwie usługi w stałej kolejności, znacznik „Rekomendujemy”, branże ze wzoru.
	 */
	class CooperationTest extends TestCase
	{
		public function test_new_offer_gets_first_industry_and_default_recommendation(): void
		{
			$data = Cooperation::initial(Cooperation::template([]));

			$this->assertSame('Ogólna', $data['industry']);
			$this->assertSame(['support', 'transformation'], array_keys($data['areas']));
			$this->assertSame(['support' => true, 'transformation' => false], array_map(fn ($area) => $area['recommended'], $data['areas']));
			$this->assertSame(Cooperation::DEFAULTS['industries'][0]['areas']['support']['points'], $data['areas']['support']['points']);
			$this->assertSame(Cooperation::DEFAULTS['note'], $data['note']);
		}

		public function test_template_without_service_texts_falls_back_to_defaults(): void
		{
			$template = Cooperation::template(['cooperation' => ['industries' => [], 'note' => 'Zdanie']]);

			$this->assertSame('Zdanie', $template['note']);
			$this->assertSame(array_column(Cooperation::DEFAULTS['industries'], 'name'), array_column($template['industries'], 'name'));

			// Wzór zapisany w dawnym układzie (cztery filary) nie ma tekstów usług.
			$old = Cooperation::template(['cooperation' => ['industries' => [['name' => 'Stara', 'areas' => ['build' => 'Strona']]]]]);
			$this->assertSame('Ogólna', $old['industries'][0]['name']);
		}

		public function test_old_four_pillar_data_is_not_current(): void
		{
			$this->assertFalse(Cooperation::isCurrent(['areas' => ['build' => ['text' => 'Strona', 'status' => 'scope']]]));
			$this->assertFalse(Cooperation::isCurrent(null));
			$this->assertTrue(Cooperation::isCurrent(['areas' => ['support' => ['points' => 'Opieka']]]));
		}

		public function test_normalize_keeps_service_order(): void
		{
			// MySQL sortuje klucze JSON: kolejność usług zawsze z kodu.
			$data = Cooperation::normalize(['areas' => [
				'transformation' => ['description' => 'ERP', 'recommended' => 1],
				'support' => ['points' => 'Opieka'],
			]]);

			$this->assertSame(['support', 'transformation'], array_keys($data['areas']));
			$this->assertTrue($data['areas']['transformation']['recommended']);
			$this->assertFalse($data['areas']['support']['recommended']);
			$this->assertSame('', $data['areas']['support']['description']);
		}

		public function test_validate_cleans_texts_and_flags(): void
		{
			$result = Cooperation::validate(['industry' => 'Producent', 'areas' => [
				'support' => ['description' => ' Opieka ', 'points' => "Kopie\nAktualizacje", 'recommended' => 'false'],
				'transformation' => ['recommended' => true],
			]]);

			$this->assertSame([], $result['errors']);
			$this->assertSame('Opieka', $result['data']['areas']['support']['description']);
			$this->assertFalse($result['data']['areas']['support']['recommended']);
			$this->assertTrue($result['data']['areas']['transformation']['recommended']);
			$this->assertSame('Producent', $result['data']['industry']);
		}

		public function test_present_splits_points_and_skips_empty_services(): void
		{
			$view = Cooperation::present(['areas' => [
				'support' => ['description' => '', 'points' => " \n ", 'recommended' => true],
				'transformation' => ['description' => 'Opis', 'points' => "ERP\n\n  Automatyzacja ", 'recommended' => false],
			]]);

			$this->assertSame(['transformation'], array_column($view['areas'], 'key'));
			$this->assertSame('Transformacja cyfrowa', $view['areas'][0]['name']);
			$this->assertSame(['ERP', 'Automatyzacja'], $view['areas'][0]['points']);
			$this->assertFalse($view['areas'][0]['recommended']);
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
