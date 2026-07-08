<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default Admin Pusat
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Pusat',
                'password' => bcrypt('password'),
                'role' => 'admin_pusat',
                'pcm_id' => null,
            ]
        );

        // Create example PCMs if the table is empty
        if (\App\Models\Pcm::count() == 0) {
            $pcmNames = ['PCM Metro Pusat', 'PCM Metro Utara', 'PCM Metro Timur', 'PCM Metro Selatan', 'PCM Metro Barat'];
            foreach ($pcmNames as $name) {
                \App\Models\Pcm::create(['nama_pcm' => $name]);
            }
        }

        // Create Admin PCM for each PCM
        $pcms = \App\Models\Pcm::all();
        foreach ($pcms as $index => $pcm) {
            $slug = \Illuminate\Support\Str::slug($pcm->nama_pcm);
            $email = "admin.{$slug}@gmail.com";
            
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'Admin ' . $pcm->nama_pcm,
                    'password' => bcrypt('password'),
                    'role' => 'admin_pcm',
                    'pcm_id' => $pcm->id,
                ]
            );
        }
    }
}
