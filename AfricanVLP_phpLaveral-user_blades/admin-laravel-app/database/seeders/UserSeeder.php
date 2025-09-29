<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Country;
use App\Models\City;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/users.json');
        if (!file_exists($jsonPath)) {
            $this->command?->warn("users.json not found at: {$jsonPath}");
            return;
        }

        $usersData = json_decode(file_get_contents($jsonPath), true) ?? [];

        // Lookups to resolve IDs from names
        $cities = City::pluck('id', 'name')->toArray();
        $countries = Country::pluck('id', 'name')->toArray();

        $hasChangePasswordColumn = Schema::hasColumn('users', 'change_password');

        // Default password for all seeded users
        $defaultPasswordHash = Hash::make('Password123!');

        foreach ($usersData as $userData) {
            if (!is_array($userData)) {
                continue;
            }

            // Resolve city and country by name if provided
            $cityId = isset($userData['city_name']) && $userData['city_name'] !== null
                ? ($cities[$userData['city_name']] ?? null)
                : null;
            $countryId = isset($userData['country_name']) && $userData['country_name'] !== null
                ? ($countries[$userData['country_name']] ?? null)
                : null;

            unset($userData['city_name'], $userData['country_name']);
            $userData['city_id'] = $cityId;
            $userData['country_id'] = $countryId;

            // Ensure required fields exist
            if (empty($userData['email'])) {
                // Skip records without an email since the column is unique and often used as identity
                continue;
            }

            // Normalize status to allowed enum values
            $allowedStatuses = ['active', 'inactive', 'suspended', 'pending'];
            if (isset($userData['status']) && !in_array($userData['status'], $allowedStatuses, true)) {
                $userData['status'] = 'pending';
            }

            // Set default hashed password if null/empty
            if (empty($userData['password'])) {
                $userData['password'] = $defaultPasswordHash;
            }

            // Optionally set change_password flag if the column exists
            if ($hasChangePasswordColumn) {
                $userData['change_password'] = true;
            }

            // Upsert by ID when provided to preserve source IDs; fallback to email
            $unique = [];
            if (!empty($userData['id'])) {
                $unique['id'] = $userData['id'];
            } else {
                $unique['email'] = $userData['email'];
            }

            User::updateOrCreate($unique, $userData);
        }
    }
}


