<?php

namespace App\Guesstimate\Document;

use App\Guesstimate\Offers\OfferContent;
use App\Guesstimate\Support\Input;

/**
 * Strona „Perspektywa dalszej współpracy” (`document.cooperation`): cztery filary współpracy OhSoFresh jako równoległe
 * obszary, bez chronologii i terminów. Każdy obszar ma listę konkretnych możliwości współpracy (`text`, jeden punkt
 * w wierszu) i status (w zakresie oferty, rekomendowany, potencjalny). Wzór w ustawieniach (`cooperation`) to wstęp, zdanie pod obszarami i zestawy opisów dla
 * branż; nowa oferta dostaje kopię pierwszej branży, a wybór branży w edytorze podmienia opisy obszarów.
 * Wstęp strony jest w `pages.cooperation.html` (WYSIWYG, jak wstępy stron support).
 */
final class Cooperation
{
	/** Filary w stałej kolejności (MySQL sortuje klucze JSON, więc kolejność zawsze z kodu). */
	public const AREAS = [
		'build' => 'Budujemy',
		'care' => 'Dbamy',
		'grow' => 'Rozwijamy',
		'transform' => 'Transformujemy',
	];

	public const STATUSES = [
		'scope' => 'W zakresie obecnej oferty',
		'recommended' => 'Rekomendowany obszar współpracy',
		'potential' => 'Potencjalny kierunek rozwoju',
	];

	/** Status w nowej ofercie: w zakresie jest strona, reszta to potencjalne kierunki, dopóki handlowiec ich nie oznaczy. */
	public const DEFAULT_STATUS = ['build' => 'scope', 'care' => 'potential', 'grow' => 'potential', 'transform' => 'potential'];

	public const MAX_INDUSTRIES = 20;

	private const LIMITS = ['industry' => 60, 'text' => 600, 'note' => 400, 'intro' => 4000];

	public const DEFAULTS = [
		'intro' => '<p>Realizacja strony internetowej może być początkiem naszej <strong>długofalowej współpracy</strong>. Wraz z rozwojem Państwa firmy możemy wspierać kolejne obszary biznesu, dostosowując zakres i tempo działań do aktualnych potrzeb oraz priorytetów.</p>',
		'note' => 'Poszczególne obszary mogą być realizowane niezależnie lub równolegle, zgodnie z potrzebami i celami biznesowymi Państwa firmy.',
		// Opisy obszarów: jeden punkt w wierszu.
		'industries' => [
			['name' => 'Ogólna', 'areas' => [
				'build' => "Strona internetowa oparta na strategii UX\nProjekt graficzny i wdrożenie\nPanel do samodzielnej edycji treści",
				'care' => "Kopie zapasowe i aktualizacje\nMonitoring bezpieczeństwa i dostępności\nGwarantowany czas reakcji",
				'grow' => "Nowe funkcjonalności i podstrony\nOptymalizacja konwersji i UX\nSEO i wydajność strony",
				'transform' => "Integracje z systemami firmy (CRM, ERP)\nAutomatyzacja procesów\nDedykowane aplikacje i narzędzia",
			]],
			['name' => 'Producent', 'areas' => [
				'build' => "Strona internetowa z katalogiem produktów\nKarty produktów z dokumentacją do pobrania\nWersje językowe dla rynków eksportowych",
				'care' => "Stała opieka technologiczna\nBezpieczeństwo i utrzymanie\nAktualizacje i kopie zapasowe",
				'grow' => "Konfigurator produktów\nRozbudowa funkcjonalności\nOptymalizacja konwersji",
				'transform' => "Integracja z ERP\nAutomatyzacja ofertowania\nObsługa zamówień online",
			]],
			['name' => 'E-commerce', 'areas' => [
				'build' => "Sklep internetowy z wygodnym procesem zakupowym\nPłatności online i integracje z przewoźnikami\nKarty produktów zoptymalizowane pod sprzedaż",
				'care' => "Aktualizacje i bezpieczeństwo sklepu\nMonitoring dostępności i wydajności\nKopie zapasowe",
				'grow' => "Optymalizacja konwersji koszyka\nProgramy lojalnościowe i rabaty\nNowe metody płatności i dostaw",
				'transform' => "Integracja z ERP i magazynem\nSprzedaż na marketplace’ach\nAutomatyzacja realizacji zamówień",
			]],
			['name' => 'Usługi B2B', 'areas' => [
				'build' => "Strona prezentująca ofertę i kompetencje\nFormularze zapytań i kontaktu\nStudia przypadków i referencje",
				'care' => "Stała opieka technologiczna\nBezpieczeństwo i utrzymanie\nAktualizacje i kopie zapasowe",
				'grow' => "Landing page kampanii\nTreści eksperckie i blog\nOptymalizacja pozyskiwania leadów",
				'transform' => "Integracja z CRM\nAutomatyzacja obsługi zapytań\nAutomatyzacja ofertowania",
			]],
			['name' => 'Gastronomia i hotelarstwo', 'areas' => [
				'build' => "Strona obiektu z ofertą i galerią\nMenu lub cennik online\nWersje językowe",
				'care' => "Stała opieka technologiczna\nAktualizacja treści i cen\nBezpieczeństwo i kopie zapasowe",
				'grow' => "Rezerwacje online\nVouchery i pakiety\nOptymalizacja konwersji",
				'transform' => "Integracja z systemem rezerwacji i POS\nAutomatyzacja komunikacji z gośćmi\nProgram lojalnościowy",
			]],
		],
	];

	/**
	 * Wzór z ustawień: wstęp, zdanie pod obszarami i branże (bez branż — branże domyślne).
	 *
	 * @return array{intro: string, note: string, industries: list<array{name: string, areas: array<string, string>}>}
	 */
	public static function template(array $settings): array
	{
		$stored = is_array($settings['cooperation'] ?? null) ? $settings['cooperation'] : [];
		$template = array_replace(self::DEFAULTS, $stored);
		$industries = self::industries($template['industries'] ?? []);

		return [
			'intro' => is_string($template['intro']) ? $template['intro'] : '',
			'note' => self::string($template['note'], self::LIMITS['note']),
			'industries' => $industries ?: self::industries(self::DEFAULTS['industries']),
		];
	}

	/**
	 * Dane strony nowej oferty: opisy pierwszej branży wzoru i statusy domyślne.
	 */
	public static function initial(array $template): array
	{
		$industry = $template['industries'][0] ?? ['name' => '', 'areas' => []];

		return self::normalize([
			'industry' => $industry['name'],
			'areas' => array_map(fn ($key) => ['text' => $industry['areas'][$key] ?? '', 'status' => self::DEFAULT_STATUS[$key]], array_combine(array_keys(self::AREAS), array_keys(self::AREAS))),
			'note' => $template['note'],
		]);
	}

	/**
	 * Dane z bazy w stałym kształcie: wszystkie obszary w kolejności AREAS, nieznany status = domyślny.
	 *
	 * @return array{industry: string, areas: array<string, array{text: string, status: string}>, note: string}
	 */
	public static function normalize(mixed $data): array
	{
		$data = is_array($data) ? $data : [];
		$areas = [];

		foreach (self::AREAS as $key => $label) {
			$area = is_array($data['areas'][$key] ?? null) ? $data['areas'][$key] : [];
			$status = $area['status'] ?? null;
			$areas[$key] = [
				'text' => self::string($area['text'] ?? '', self::LIMITS['text']),
				'status' => is_string($status) && isset(self::STATUSES[$status]) ? $status : self::DEFAULT_STATUS[$key],
			];
		}

		return [
			'industry' => self::string($data['industry'] ?? '', self::LIMITS['industry']),
			'areas' => $areas,
			'note' => self::string($data['note'] ?? '', self::LIMITS['note']),
		];
	}

	/**
	 * Dane z edytora dokumentu. „data” = oczyszczone dane także przy błędach (podgląd na żywo).
	 *
	 * @return array{data: array, errors: array<string, string>}
	 */
	public static function validate(mixed $input): array
	{
		$input = is_array($input) ? $input : [];
		$errors = [];
		$areas = [];

		foreach (self::AREAS as $key => $label) {
			$area = is_array($input['areas'][$key] ?? null) ? $input['areas'][$key] : [];
			$status = $area['status'] ?? null;

			if (! is_string($status) || ! isset(self::STATUSES[$status])) {
				$errors["areas.{$key}.status"] = sprintf('%s: wybierz status.', $label);
			}

			$areas[$key] = ['text' => self::text($area['text'] ?? '', self::LIMITS['text']), 'status' => $status];
		}

		$data = self::normalize([
			'industry' => self::line($input['industry'] ?? '', self::LIMITS['industry']),
			'areas' => $areas,
			'note' => self::text($input['note'] ?? '', self::LIMITS['note']),
		]);

		return ['data' => $data, 'errors' => $errors];
	}

	/**
	 * Wzór w ustawieniach: wstęp (HTML z edytora), zdanie pod obszarami i co najmniej jedna branża z nazwą.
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
				$areas[$key] = self::text($industry['areas'][$key] ?? '', self::LIMITS['text']);
			}

			// Pusta dodana branża jest pomijana (jak puste pozycje innych list).
			if ($name === '' && ! array_filter($areas, fn ($text) => $text !== '')) {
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
	 * Dane strony (snapshot publikacji): obszary z punktami (wiersze opisu; obszar bez punktów jest pominięty),
	 * numerem filaru i statusem.
	 */
	public static function present(array $data): array
	{
		$data = self::normalize($data);
		$areas = [];
		$number = 0;

		foreach ($data['areas'] as $key => $area) {
			$number++;
			$points = array_values(array_filter(array_map('trim', preg_split('/\R/u', $area['text'])), fn ($line) => $line !== ''));

			if ($points) {
				$areas[] = [
					'key' => $key,
					'number' => sprintf('%02d', $number),
					'name' => self::AREAS[$key],
					'points' => $points,
					'status' => $area['status'],
					'status_label' => self::STATUSES[$area['status']],
				];
			}
		}

		return ['areas' => $areas, 'note' => $data['note']];
	}

	/**
	 * @return list<array{name: string, areas: array<string, string>}>
	 */
	private static function industries(mixed $industries): array
	{
		$out = [];

		foreach (array_slice(array_values(is_array($industries) ? $industries : []), 0, self::MAX_INDUSTRIES) as $industry) {
			$industry = is_array($industry) ? $industry : [];
			$areas = [];

			foreach (self::AREAS as $key => $label) {
				$areas[$key] = self::string($industry['areas'][$key] ?? '', self::LIMITS['text']);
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
