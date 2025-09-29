<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OrganizationUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/organization_users.json');
        if (!file_exists($jsonPath)) {
            Log::warning('organization_users.json not found at ' . $jsonPath);
            return;
        }

        $rows = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($rows)) {
            Log::warning('organization_users.json could not be parsed.');
            return;
        }

        foreach ($rows as $row) {
            $organizationId = isset($row['organization_id']) ? (int) $row['organization_id'] : null;
            $userId = isset($row['user_id']) ? (int) $row['user_id'] : null;

            if (!$organizationId || !$userId) {
                continue; // skip invalid associations
            }

            // Ensure FK targets exist to avoid constraint errors
            $orgExists = DB::table('organizations')->where('id', $organizationId)->exists();
            $userExists = DB::table('users')->where('id', $userId)->exists();
            if (!$orgExists || !$userExists) {
                continue;
            }

            // Map legacy roles to our enum
            $role = $row['role'] ?? 'member';
            $role = match (strtolower((string) $role)) {
                'admin' => 'admin',
                'moderator' => 'moderator',
                'viewer' => 'viewer',
                'member', 'basic', 'user' => 'member',
                default => 'member',
            };

            // Map legacy status to our enum
            $statusRaw = $row['status'] ?? 'pending';
            $status = match (strtolower((string) $statusRaw)) {
                '1', 'active' => 'active',
                '0', 'inactive' => 'inactive',
                'suspended' => 'suspended',
                default => 'pending',
            };

            $createdAt = self::parseDateTime($row['created'] ?? null);
            $updatedAt = self::parseDateTime($row['modified'] ?? null) ?? $createdAt;
            $joinedDate = $createdAt;

            DB::table('organization_users')->updateOrInsert(
                [
                    'organization_id' => $organizationId,
                    'user_id' => $userId,
                ],
                [
                    'role' => $role,
                    'status' => $status,
                    'joined_date' => $joinedDate,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]
            );
        }
    }

    private static function parseDateTime(?string $value): ?Carbon
    {
        if (!$value) {
            return null;
        }
        try {
            return Carbon::parse($value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}


