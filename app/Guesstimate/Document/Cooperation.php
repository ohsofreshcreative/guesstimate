<?php

namespace App\Guesstimate\Document;

use App\Guesstimate\Offers\OfferContent;
use App\Guesstimate\Support\Input;

/**
 * Strona „Perspektywa dalszej współpracy” (`document.cooperation`): dwie konkretne usługi po wdrożeniu — pakiety support
 * i transformacja cyfrowa. Każda ma opis, listę punktów (`points`, jeden punkt w wierszu) i znacznik „Rekomendujemy”.
 * Wzór w ustawieniach (`cooperation`) to wstęp, zdanie pod usługami i zestawy opisów dla branż; nowa oferta dostaje
 * kopię pierwszej branży, a wybór branży w edytorze podmienia opisy i punkty usług.
 * Wstęp strony jest w `pages.cooperation.html` (WYSIWYG, jak wstępy stron support).
 */
final class Cooperation
{
	/** Usługi w stałej kolejności (MySQL sortuje klucze JSON, więc kolejność zawsze z kodu). */
	public const AREAS = [
		'support' => 'Pakiety support',
		'transformation' => 'Transformacja cyfrowa',
	];

	public const RECOMMENDED_LABEL = 'Rekomendujemy';

	/** Znacznik w nowej ofercie: po wdrożeniu strony naturalnym krokiem jest opieka. */
	public const DEFAULT_RECOMMENDED = ['support' => true, 'transformation' => false];

	public const MAX_INDUSTRIES = 20;

	private const LIMITS = ['industry' => 60, 'description' => 400, 'points' => 600, 'note' => 400, 'intro' => 4000];

	public const DEFAULTS = [
		'intro' => '<p>Realizacja strony internetowej może być początkiem naszej <strong>długofalowej współpracy</strong>. Wraz z rozwojem Państwa firmy możemy wspierać kolejne obszary biznesu, dostosowując zakres i tempo działań do aktualnych potrzeb oraz priorytetów.</p>',
		'note' => 'Obie formy współpracy mogą być realizowane niezależnie lub równolegle, zgodnie z potrzebami i celami biznesowymi Państwa firmy.',
		// Punkty: jeden w wierszu.
		'industries' => [
			['name' => 'Ogólna', 'areas' => [
				'support' => [
					'description' => 'Stała opieka techniczna nad stroną po wdrożeniu. Dbamy o bezpieczeństwo, aktualizacje i szybką pomoc, żeby strona zawsze działała bez zarzutu.',
					'points' => "Aktualizacje WordPressa i wtyczek\nKopie zapasowe i monitoring bezpieczeństwa\nGwarantowany czas reakcji na zgłoszenia\nPula godzin na drobne zmiany i rozwój",
				],
				'transformation' => [
					'description' => 'Wykorzystujemy technologię, żeby usprawnić procesy w Państwa firmie: łączymy systemy, automatyzujemy powtarzalną pracę i tworzymy narzędzia szyte na miarę.',
					'points' => "Integracje z systemami firmy (CRM, ERP)\nAutomatyzacja procesów i obiegu dokumentów\nDedykowane aplikacje i panele\nWykorzystanie AI w codziennej pracy",
				],
			]],
			['name' => 'Producent', 'areas' => [
				'support' => [
					'description' => 'Opieka nad stroną i katalogiem produktów po wdrożeniu: bezpieczeństwo, aktualizacje i szybka pomoc przy zmianach w ofercie.',
					'points' => "Aktualizacje i kopie zapasowe\nMonitoring bezpieczeństwa i dostępności\nPomoc przy aktualizacji katalogu produktów\nGwarantowany czas reakcji",
				],
				'transformation' => [
					'description' => 'Cyfrowe narzędzia dla sprzedaży i produkcji: od integracji z ERP po automatyczne przygotowanie ofert dla klientów.',
					'points' => "Integracja katalogu z ERP\nAutomatyzacja ofertowania\nPortal B2B dla dystrybutorów\nKonfigurator produktów",
				],
			]],
			['name' => 'E-commerce', 'areas' => [
				'support' => [
					'description' => 'Sklep musi działać 24/7. Dbamy o jego bezpieczeństwo, wydajność i aktualizacje, a w razie problemu reagujemy od razu.',
					'points' => "Aktualizacje WooCommerce i wtyczek\nMonitoring dostępności i wydajności\nKopie zapasowe i bezpieczeństwo płatności\nGwarantowany czas reakcji",
				],
				'transformation' => [
					'description' => 'Automatyzujemy obsługę zamówień i łączymy sklep z resztą firmy, żeby sprzedaż rosła bez dokładania pracy ręcznej.',
					'points' => "Integracja z ERP i magazynem\nSprzedaż na marketplace’ach\nAutomatyzacja realizacji zamówień\nPersonalizacja i rekomendacje produktów",
				],
			]],
			['name' => 'Usługi B2B', 'areas' => [
				'support' => [
					'description' => 'Opieka nad stroną, która pozyskuje klientów: bezpieczeństwo, aktualizacje i szybkie zmiany treści, gdy rozwija się oferta.',
					'points' => "Aktualizacje i kopie zapasowe\nMonitoring bezpieczeństwa\nPula godzin na zmiany treści i nowe podstrony\nGwarantowany czas reakcji",
				],
				'transformation' => [
					'description' => 'Usprawniamy drogę od zapytania do umowy: łączymy stronę z CRM i automatyzujemy obsługę klientów.',
					'points' => "Integracja formularzy z CRM\nAutomatyzacja obsługi zapytań\nAutomatyzacja ofertowania\nPortal klienta",
				],
			]],
			['name' => 'Gastronomia i hotelarstwo', 'areas' => [
				'support' => [
					'description' => 'Opieka nad stroną obiektu: aktualne menu i ceny, bezpieczeństwo i szybka pomoc, także w sezonie.',
					'points' => "Aktualizacja menu, cen i oferty\nAktualizacje i kopie zapasowe\nMonitoring bezpieczeństwa\nGwarantowany czas reakcji",
				],
				'transformation' => [
					'description' => 'Cyfrowe narzędzia, które odciążają obsługę i zwiększają liczbę rezerwacji bezpośrednich.',
					'points' => "Rezerwacje online zintegrowane z systemem\nIntegracja z POS i PMS\nAutomatyczna komunikacja z gośćmi\nProgram lojalnościowy i vouchery",
				],
			]],
		],
	];

	/**
	 * Wzór z ustawień: wstęp, zdanie pod usługami i branże. Bez branż albo z branżami zapisanymi w dawnym układzie
	 * (cztery filary, żadnej treści usług) — branże domyślne.
	 *
	 * @return array{intro: string, note: string, industries: list<array{name: string, areas: array<string, array{description: string, points: string}>}>}
	 */
	public static function template(array $settings): array
	{
		$stored = is_array($settings['cooperation'] ?? null) ? $settings['cooperation'] : [];
		$template = array_replace(self::DEFAULTS, $stored);
		$industries = self::industries($template['industries'] ?? []);
		$filled = array_filter($industries, fn ($industry) => array_filter($industry['areas'], fn ($area) => $area['description'] !== '' || $area['points'] !== ''));

		return [
			'intro' => is_string($template['intro']) ? $template['intro'] : '',
			'note' => self::string($template['note'], self::LIMITS['note']),
			'industries' => $filled ? $industries : self::industries(self::DEFAULTS['industries']),
		];
	}

	/**
	 * Dane strony nowej oferty: opisy pierwszej branży wzoru i domyślne znaczniki „Rekomendujemy”.
	 */
	public static function initial(array $template): array
	{
		$industry = $template['industries'][0] ?? ['name' => '', 'areas' => []];
		$areas = [];

		foreach (self::AREAS as $key => $label) {
			$areas[$key] = ($industry['areas'][$key] ?? []) + ['recommended' => self::DEFAULT_RECOMMENDED[$key]];
		}

		return self::normalize(['industry' => $industry['name'], 'areas' => $areas, 'note' => $template['note']]);
	}

	/**
	 * Czy zapisane dane mają obecny układ (usługi). Dane z czterema filarami zastępuje się danymi nowej oferty.
	 */
	public static function isCurrent(mixed $data): bool
	{
		return is_array($data) && is_array($data['areas'] ?? null) && array_intersect_key(self::AREAS, $data['areas']) !== [];
	}

	/**
	 * Dane z bazy w stałym kształcie: wszystkie usługi w kolejności AREAS.
	 *
	 * @return array{industry: string, areas: array<string, array{description: string, points: string, recommended: bool}>, note: string}
	 */
	public static function normalize(mixed $data): array
	{
		$data = is_array($data) ? $data : [];
		$areas = [];

		foreach (self::AREAS as $key => $label) {
			$area = is_array($data['areas'][$key] ?? null) ? $data['areas'][$key] : [];
			$areas[$key] = [
				'description' => self::string($area['description'] ?? '', self::LIMITS['description']),
				'points' => self::string($area['points'] ?? '', self::LIMITS['points']),
				'recommended' => (bool) ($area['recommended'] ?? false),
			];
		}

		return [
			'industry' => self::string($data['industry'] ?? '', self::LIMITS['industry']),
			'areas' => $areas,
			'note' => self::string($data['note'] ?? '', self::LIMITS['note']),
		];
	}

	/**
	 * Dane z edytora dokumentu (same teksty i przełączniki — nie ma czego odrzucać).
	 *
	 * @return array{data: array, errors: array<string, string>}
	 */
	public static function validate(mixed $input): array
	{
		$input = is_array($input) ? $input : [];
		$areas = [];

		foreach (self::AREAS as $key => $label) {
			$area = is_array($input['areas'][$key] ?? null) ? $input['areas'][$key] : [];
			$areas[$key] = [
				'description' => self::text($area['description'] ?? '', self::LIMITS['description']),
				'points' => self::text($area['points'] ?? '', self::LIMITS['points']),
				'recommended' => filter_var($area['recommended'] ?? false, FILTER_VALIDATE_BOOL),
			];
		}

		$data = self::normalize([
			'industry' => self::line($input['industry'] ?? '', self::LIMITS['industry']),
			'areas' => $areas,
			'note' => self::text($input['note'] ?? '', self::LIMITS['note']),
		]);

		return ['data' => $data, 'errors' => []];
	}

	/**
	 * Wzór w ustawieniach: wstęp (HTML z edytora), zdanie pod usługami i co najmniej jedna branża z nazwą.
	 *
	 * @return array{data: array, errors: array<string, string>}
	 */
	public static function validateTemplate(mixed $input): array
	{
		$input = is_array($input) ? $input : [];
		$errors = [];
		$intro = OfferContent::clean($input['intro'] ?? '', headings: true);

		if (mb_strlen($intro) > self::LIMITS['intro']) {
			$errors['intro'] = 'Wstęp jest za długi.';
		}

		$industries = [];
		$raw = array_values(is_array($input['industries'] ?? null) ? $input['industries'] : []);

		if (count($raw) > self::MAX_INDUSTRIES) {
			$errors['industries'] = sprintf('Najwyżej %d branż.', self::MAX_INDUSTRIES);
			$raw = array_slice($raw, 0, self::MAX_INDUSTRIES);
		}

		foreach ($raw as $industry) {
			$industry = is_array($industry) ? $industry : [];
			$name = self::line($industry['name'] ?? '', self::LIMITS['industry']);
			$areas = [];

			foreach (self::AREAS as $key => $label) {
				$area = is_array($industry['areas'][$key] ?? null) ? $industry['areas'][$key] : [];
				$areas[$key] = [
					'description' => self::text($area['description'] ?? '', self::LIMITS['description']),
					'points' => self::text($area['points'] ?? '', self::LIMITS['points']),
				];
			}

			// Pusta dodana branża jest pomijana (jak puste pozycje innych list).
			if ($name === '' && ! array_filter($areas, fn ($area) => $area['description'] !== '' || $area['points'] !== '')) {
				continue;
			}

			if ($name === '') {
				$errors['industries.' . count($industries) . '.name'] = sprintf('Branża %d: podaj nazwę.', count($industries) + 1);
			}

			$industries[] = ['name' => $name, 'areas' => $areas];
		}

		if (! $industries) {
			$errors['industries'] = 'Dodaj co najmniej jedną branżę.';
		}

		return [
			'data' => [
				'intro' => mb_substr($intro, 0, self::LIMITS['intro']),
				'note' => self::text($input['note'] ?? '', self::LIMITS['note']),
				'industries' => $industries,
			],
			'errors' => $errors,
		];
	}

	/**
	 * Dane strony (snapshot publikacji): usługi z opisem, punktami (wiersze; puste pominięte) i znacznikiem.
	 * Usługa bez opisu i punktów nie pojawia się na stronie.
	 */
	public static function present(array $data): array
	{
		$data = self::normalize($data);
		$areas = [];

		foreach ($data['areas'] as $key => $area) {
			$points = array_values(array_filter(array_map('trim', preg_split('/\R/u', $area['points'])), fn ($line) => $line !== ''));

			if ($points || $area['description'] !== '') {
				$areas[] = [
					'key' => $key,
					'name' => self::AREAS[$key],
					'description' => $area['description'],
					'points' => $points,
					'recommended' => $area['recommended'],
				];
			}
		}

		return ['areas' => $areas, 'note' => $data['note']];
	}

	/**
	 * @return list<array{name: string, areas: array<string, array{description: string, points: string}>}>
	 */
	private static function industries(mixed $industries): array
	{
		$out = [];

		foreach (array_slice(array_values(is_array($industries) ? $industries : []), 0, self::MAX_INDUSTRIES) as $industry) {
			$industry = is_array($industry) ? $industry : [];
			$areas = [];

			foreach (self::AREAS as $key => $label) {
				$area = is_array($industry['areas'][$key] ?? null) ? $industry['areas'][$key] : [];
				$areas[$key] = [
					'description' => self::string($area['description'] ?? '', self::LIMITS['description']),
					'points' => self::string($area['points'] ?? '', self::LIMITS['points']),
				];
			}

			$out[] = ['name' => self::string($industry['name'] ?? '', self::LIMITS['industry']), 'areas' => $areas];
		}

		return $out;
	}

	private static function string(mixed $value, int $max): string
	{
		return is_scalar($value) ? mb_substr(trim((string) $value), 0, $max) : '';
	}

	private static function line(mixed $value, int $max): string
	{
		return mb_substr((string) (Input::line(is_scalar($value) ? (string) $value : '') ?? ''), 0, $max);
	}

	private static function text(mixed $value, int $max): string
	{
		return mb_substr((string) (Input::text(is_scalar($value) ? (string) $value : '') ?? ''), 0, $max);
	}
}
