<?php
namespace App\DataFixtures\Faker;

use Faker\Factory;
use Faker\Provider\Base;

class WineProvider extends Base
{
    protected static array $types = ['Red', 'White', 'Rosé', 'Sparkling', 'Dessert'];

    protected static array $catalog = [
        'France' => [
            'locale' => 'fr_FR',
            'regions' => ['Bordeaux', 'Burgundy', 'Champagne', 'Rhône Valley', 'Loire Valley', 'Alsace'],
            'varieties' => ['Cabernet Sauvignon', 'Merlot', 'Pinot Noir', 'Syrah', 'Chardonnay', 'Sauvignon Blanc'],
            'prefixes' => ['Château', 'Domaine', 'Maison'],
        ],
        'Italy' => [
            'locale' => 'it_IT',
            'regions' => ['Tuscany', 'Piedmont', 'Veneto', 'Sicily', 'Chianti', 'Barolo'],
            'varieties' => ['Sangiovese', 'Nebbiolo', 'Barbera', 'Pinot Grigio', 'Montepulciano', 'Glera'],
            'prefixes' => ['Tenuta', 'Castello', 'Podere', 'Cantina'],
        ],
        'Australia' => [
            'locale' => 'en_AU',
            'regions' => ['Barossa Valley', 'Margaret River', 'Hunter Valley', 'Yarra Valley', 'McLaren Vale'],
            'varieties' => ['Shiraz', 'Cabernet Sauvignon', 'Chardonnay', 'Semillon', 'Riesling', 'Grenache'],
            'prefixes' => ['Estate', 'Vineyards', 'Wines', 'Cellars'], // Used as suffix
        ],
        'Spain' => [
            'locale' => 'es_ES',
            'regions' => ['Rioja', 'Ribera del Duero', 'Priorat', 'Rías Baixas', 'Jerez'],
            'varieties' => ['Tempranillo', 'Garnacha', 'Albariño', 'Verdejo', 'Monastrell'],
            'prefixes' => ['Bodegas', 'Viña', 'Marqués de'],
        ],
        'USA' => [
            'locale' => 'en_US',
            'regions' => ['Napa Valley', 'Sonoma', 'Willamette Valley', 'Paso Robles', 'Columbia Valley'],
            'varieties' => ['Cabernet Sauvignon', 'Pinot Noir', 'Zinfandel', 'Chardonnay', 'Merlot'],
            'prefixes' => ['Vineyards', 'Winery', 'Cellars', 'Estate'], // Used as suffix
        ],
    ];

    public function wineType(): string
    {
        return static::randomElement(static::$types);
    }

    public function wineCountry(): string
    {
        return static::randomElement(array_keys(static::$catalog));
    }

    public function wineRegion(?string $country = null): string
    {
        $country ??= $this->wineCountry();
        return static::randomElement(static::$catalog[$country]['regions']);
    }

    public function wineVariety(?string $country = null): string
    {
        $country ??= $this->wineCountry();
        return static::randomElement(static::$catalog[$country]['varieties']);
    }

    public function wineVintage(int $minYear = 1990): int
    {
        return static::numberBetween($minYear, (int) date('Y'));
    }

    public function wineWinery(?string $country = null): string
    {
        $country ??= $this->wineCountry();
        $data = static::$catalog[$country];

        // Use a localized Faker instance so surnames match the country
        $localFaker = Factory::create($data['locale']);
        $lastName = $localFaker->lastName();
        $term = static::randomElement($data['prefixes']);

        // New World wines usually put the term after the name (e.g., "Smith Vineyards")
        if (in_array($country, ['Australia', 'USA'], true)) {
            return sprintf('%s %s', $lastName, $term);
        }

        // Old World wines usually put the term before the name (e.g., "Castello Rossi")
        return sprintf('%s %s', $term, $lastName);
    }

    public function wineName(?string $country = null): string
    {
        $country ??= $this->wineCountry();

        return sprintf(
            '%s %s %s',
            $this->wineWinery($country),
            $this->wineRegion($country),
            $this->wineVariety($country)
        );
    }
}
