<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class AwdahDataSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/awdah_fake_data.json');

        if (!File::exists($path)) {
            throw new \RuntimeException('Fake data JSON file not found.');
        }

        $data = json_decode(File::get($path), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException(
                'Invalid JSON file: ' . json_last_error_msg()
            );
        }

        DB::transaction(function () use ($data) {

            // Users
            $users = $data['users'] ?? [];

            foreach ($users as &$user) {
                if (!empty($user['password'])) {
                    $user['password'] = Hash::make($user['password']);
                }
            }
            unset($user);

            if (!empty($users)) {
                DB::table('users')->insert($users);
            }

            // OTP Codes
            $otpCodes = $data['otp_codes'] ?? [];

            if (!empty($otpCodes)) {
                DB::table('otp_codes')->insert($otpCodes);
            }

            // Reports
            $reports = $data['reports'] ?? [];

            if (!empty($reports)) {
                DB::table('reports')->insert($reports);
            }

            // Report Images
            $reportImages = $this->encodeJsonColumns(
                $data['report_images'] ?? [],
                ['face_embedding']
            );

            if (!empty($reportImages)) {
                DB::table('report_images')->insert($reportImages);
            }

            // Report Matches
            $reportMatches = $data['report_matches'] ?? [];

            if (!empty($reportMatches)) {
                DB::table('report_matches')->insert($reportMatches);
            }

            // Image Searches
            $imageSearches = $this->encodeJsonColumns(
                $data['image_searches'] ?? [],
                ['face_embedding', 'results_snapshot']
            );

            if (!empty($imageSearches)) {
                DB::table('image_searches')->insert($imageSearches);
            }

            // Notifications
            $notifications = $this->encodeJsonColumns(
                $data['notifications'] ?? [],
                ['data']
            );

            if (!empty($notifications)) {
                DB::table('notifications')->insert($notifications);
            }
        });
    }

    private function encodeJsonColumns(array $rows, array $columns): array
    {
        foreach ($rows as &$row) {
            foreach ($columns as $column) {

                if (
                    !array_key_exists($column, $row) ||
                    $row[$column] === null
                ) {
                    continue;
                }

                if (is_array($row[$column]) || is_object($row[$column])) {
                    $row[$column] = json_encode(
                        $row[$column],
                        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                    );
                }
            }
        }

        unset($row);

        return $rows;
    }
}
