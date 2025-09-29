<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            [
                'name' => 'North Africa',
                'code' => 'NA',
                'description' => 'Northern African region including countries like Egypt, Libya, Tunisia, Algeria, Morocco, and Sudan.',
                'status' => 'active',
                'settings' => [
                    'timezone' => 'Africa/Cairo',
                    'currency' => 'EGP',
                    'languages' => ['Arabic', 'French', 'Berber']
                ]
            ],
            [
                'name' => 'East Africa',
                'code' => 'EA',
                'description' => 'Eastern African region including countries like Kenya, Tanzania, Uganda, Ethiopia, Rwanda, and others.',
                'status' => 'active',
                'settings' => [
                    'timezone' => 'Africa/Nairobi',
                    'currency' => 'KES',
                    'languages' => ['Swahili', 'English', 'Amharic', 'French']
                ]
            ],
                        [
                'name' => 'Central Africa',
                'code' => 'CA',
                'description' => 'Central African region including countries like Cameroon, Chad, Central African Republic, Democratic Republic of Congo, and others.',
                'status' => 'active',
                'settings' => [
                    'timezone' => 'Africa/Douala',
                    'currency' => 'XAF',
                    'languages' => ['French', 'English', 'Arabic', 'Sango']
                ]
            ],

            [
                'name' => 'Southern Africa',
                'code' => 'SA',
                'description' => 'Southern African region including countries like South Africa, Zimbabwe, Zambia, Botswana, Namibia, and others.',
                'status' => 'active',
                'settings' => [
                    'timezone' => 'Africa/Johannesburg',
                    'currency' => 'ZAR',
                    'languages' => ['English', 'Afrikaans', 'Zulu', 'Xhosa']
                ]
            ],
            [
                'name' => 'West Africa',
                'code' => 'WA',
                'description' => 'Western African region including countries like Nigeria, Ghana, Senegal, Mali, Burkina Faso, and others.',
                'status' => 'active',
                'settings' => [
                    'timezone' => 'Africa/Lagos',
                    'currency' => 'NGN',
                    'languages' => ['English', 'French', 'Hausa', 'Yoruba', 'Igbo']
                ]
            ]
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}