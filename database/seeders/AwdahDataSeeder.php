<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AwdahDataSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/awdah_fake_data.json');
        $data = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data) {
            $this->seedUsers($data['users']);
            $this->seedOtpCodes($data['otp_codes']);

            $this->insert('reports', $data['reports']);
            $this->insert('report_images', $data['report_images'], ['face_embedding']);
            $this->insert('report_matches', $data['report_matches']);
            $this->insert('image_searches', $data['image_searches'], ['face_embedding', 'results_snapshot']);
            $this->insert('notifications', $data['notifications'], ['data']);
            $this->insert('case_code_sequences', $data['case_code_sequences']);
        });
    }

    private function seedUsers(array $users): void
    {
        foreach ($users as $row) {
            $nationalId = $row['national_id'];
            unset($row['national_id']);

            $row['password'] = Hash::make($row['password']);
            $row['national_id_encrypted'] = Crypt::encryptString($nationalId);
            $row['national_id_hash'] = self::nationalIdHash($nationalId);

            DB::table('users')->insert($row);
        }
    }

    private function seedOtpCodes(array $codes): void
    {
        foreach ($codes as $row) {
            $row['code'] = Hash::make($row['code']);
            DB::table('otp_codes')->insert($row);
        }
    }


    private function insert(string $table, array $rows, array $jsonColumns = []): void
    {
        foreach ($rows as $row) {
            foreach ($jsonColumns as $column) {
                if (array_key_exists($column, $row) && $row[$column] !== null) {
                    $row[$column] = json_encode($row[$column], JSON_UNESCAPED_UNICODE);
                }
            }

            DB::table($table)->insert($row);
        }
    }


    public static function nationalIdHash(string $nationalId): string
    {
        return hash_hmac('sha256', $nationalId, config('app.key'));
    }
}
