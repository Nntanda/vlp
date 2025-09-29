<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/countries.json');
        $countriesData = json_decode(file_get_contents($jsonPath), true);
        
        $africanRegions = [1, 2, 3, 4, 5]; // North, East, Central, West, Southern Africa
        
        foreach ($countriesData as $countryData) {
            if (in_array($countryData['region_id'], $africanRegions)) {
                $currencyCode = $this->getCurrencyCode($countryData['iso']);
                
                Country::create([
                    'code' => $countryData['iso3'] ?? strtoupper($countryData['iso']),
                    'iso_code' => $countryData['iso'],
                    'iso' => $countryData['iso'],
                    'name' => $countryData['name'],
                    'nicename' => $countryData['nicename'],
                    'iso3' => $countryData['iso3'],
                    'numcode' => $countryData['numcode'],
                    'phonecode' => $countryData['phonecode'],
                    'region_id' => $countryData['region_id'],
                    'flag_url' => 'https://flagcdn.com/w320/' . strtolower($countryData['iso']) . '.png',
                    'currency_code' => $currencyCode,
                    'phone_code' => '+' . $countryData['phonecode'],
                    'latitude' => null,
                    'longitude' => null,
                    'status' => $countryData['status'] == 1 ? 'active' : 'inactive',
                    'settings' => [
                        'capital' => $countryData['capital'] ?? null,
                        'official_language' => $countryData['official_language'] ?? null,
                        'population' => $countryData['population'] ?? null,
                    ]
                ]);
            }
        }
    }
    
    private function getCurrencyCode($isoCode)
    {
        $currencies = [
            'DZ' => 'DZD', 'AO' => 'AOA', 'BJ' => 'XOF', 'BW' => 'BWP', 'BF' => 'XOF',
            'BI' => 'BIF', 'CM' => 'XAF', 'CV' => 'CVE', 'CF' => 'XAF', 'TD' => 'XAF',
            'KM' => 'KMF', 'CG' => 'XAF', 'CD' => 'CDF', 'CI' => 'XOF', 'DJ' => 'DJF',
            'EG' => 'EGP', 'GQ' => 'XAF', 'ER' => 'ERN', 'ET' => 'ETB', 'GA' => 'XAF',
            'GM' => 'GMD', 'GH' => 'GHS', 'GN' => 'GNF', 'GW' => 'XOF', 'KE' => 'KES',
            'LS' => 'LSL', 'LR' => 'LRD', 'LY' => 'LYD', 'MG' => 'MGA', 'MW' => 'MWK',
            'ML' => 'XOF', 'MR' => 'MRU', 'MU' => 'MUR', 'YT' => 'EUR', 'MA' => 'MAD',
            'MZ' => 'MZN', 'NA' => 'NAD', 'NE' => 'XOF', 'NG' => 'NGN', 'RE' => 'EUR',
            'RW' => 'RWF', 'SH' => 'SHP', 'ST' => 'STN', 'SN' => 'XOF', 'SC' => 'SCR',
            'SL' => 'SLE', 'SO' => 'SOS', 'ZA' => 'ZAR', 'SD' => 'SDG', 'SZ' => 'SZL',
            'TZ' => 'TZS', 'TG' => 'XOF', 'TN' => 'TND', 'UG' => 'UGX', 'ZM' => 'ZMW',
            'ZW' => 'ZWL'
        ];
        
        return $currencies[$isoCode] ?? 'USD';
    }
}