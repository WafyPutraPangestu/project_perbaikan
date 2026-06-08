<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\brands;
use App\Models\components;
use App\Models\asset;
use App\Models\tickets;
use App\Models\tickets_logs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // ==========================================
        // 1. SEED USERS (Admin, Teknisi, User Regular)
        // ==========================================
        $admin = User::create([
            'id' => Str::uuid(),
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $teknisiList = [];
        for ($i = 1; $i <= 3; $i++) {
            $teknisiList[] = User::create([
                'id' => Str::uuid(),
                'name' => 'Teknisi ' . $faker->firstName,
                'email' => "teknisi{$i}@example.com",
                'password' => Hash::make('password'),
                'role' => 'teknisi',
                'email_verified_at' => now(),
            ]);
        }

        $userList = [];
        for ($i = 1; $i <= 10; $i++) {
            $userList[] = User::create([
                'id' => Str::uuid(),
                'name' => $faker->name,
                'email' => "user{$i}@example.com",
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        // ==========================================
        // 2. SEED BRANDS & COMPONENTS
        // ==========================================
        $brandNames = ['Lenovo', 'HP', 'Dell', 'Asus', 'Apple', 'Cisco'];
        $brands = [];
        foreach ($brandNames as $name) {
            $brands[] = brands::create(['name' => $name]);
        }

        $componentNames = [
            'SSD 512GB',
            'RAM 8GB DDR4',
            'Thermal Paste',
            'LCD Replacement Panel',
            'Power Supply 500W',
            'Keyboard Module',
            'Cooling Fan'
        ];
        $components = [];
        foreach ($componentNames as $name) {
            $components[] = components::create([
                'name' => $name,
                'stock' => $faker->numberBetween(10, 100)
            ]);
        }

        // ==========================================
        // 3. SEED ASSETS
        // ==========================================
        $assets = [];
        foreach ($userList as $user) {
            // Berikan 1-2 aset untuk setiap user
            $assetCount = $faker->numberBetween(1, 2);
            for ($i = 0; $i < $assetCount; $i++) {
                $assets[] = asset::create([
                    'id' => Str::uuid(),
                    'brand_id' => $faker->randomElement($brands)->id,
                    'user_id' => $user->id,
                    'serial_number' => strtoupper($faker->bothify('SN-????-####-????')),
                    'specifications' => json_encode([
                        'processor' => $faker->randomElement(['Core i5', 'Core i7', 'Ryzen 5', 'M1']),
                        'ram' => $faker->randomElement(['8GB', '16GB']),
                        'storage' => '512GB SSD'
                    ]),
                    'status' => 'active',
                ]);
            }
        }

        // ==========================================
        // 4. SEED TICKETS & RETROSPECTIVE DATA
        // ==========================================
        $ticketStatuses = ['pending', 'in_progress', 'resolved', 'closed'];
        $priorities = ['low', 'medium', 'high', 'urgent'];

        // Buat 50 tiket dengan tanggal mundur (untuk grafik retrospektif 6 bulan terakhir)
        for ($i = 0; $i < 50; $i++) {
            $createdDate = Carbon::now()->subDays($faker->numberBetween(1, 180));
            $asset = $faker->randomElement($assets);
            $teknisi = $faker->randomElement($teknisiList);

            // Tentukan status akhir tiket ini (mayoritas resolved/closed agar data analisis kaya)
            $finalStatus = $faker->randomElement(
                array_merge(array_fill(0, 7, 'closed'), array_fill(0, 2, 'resolved'), ['in_progress', 'pending'])
            );

            $ticket = tickets::create([
                'id' => Str::uuid(),
                'user_id' => $asset->user_id,
                'asset_id' => $asset->id,
                'technician_id' => in_array($finalStatus, ['pending']) ? null : $teknisi->id,
                'subject' => $faker->sentence(4),
                'description' => $faker->paragraph(2),
                'status' => $finalStatus,
                'priority' => $faker->randomElement($priorities),
                'created_at' => $createdDate,
                'updated_at' => $createdDate,
            ]);

            // ==========================================
            // 5. SEED TICKET LOGS (Simulasi Alur Waktu)
            // ==========================================
            $currentDate = clone $createdDate;

            // Log: Ticket Created (Dari Sistem / User)
            tickets_logs::create([
                'ticket_id' => $ticket->id,
                'status_from' => 'none',
                'status_to' => 'pending',
                'changed_by_id' => $ticket->user_id,
                'notes' => 'Ticket submitted by user.',
                'created_at' => $currentDate,
            ]);

            if (in_array($finalStatus, ['in_progress', 'resolved', 'closed'])) {
                $currentDate->addHours($faker->numberBetween(1, 48)); // Waktu response

                tickets_logs::create([
                    'ticket_id' => $ticket->id,
                    'status_from' => 'pending',
                    'status_to' => 'in_progress',
                    'changed_by_id' => $teknisi->id,
                    'notes' => 'Technician started working on the issue.',
                    'created_at' => $currentDate,
                ]);
            }

            if (in_array($finalStatus, ['resolved', 'closed'])) {
                $currentDate->addDays($faker->numberBetween(1, 5)); // Waktu pengerjaan

                tickets_logs::create([
                    'ticket_id' => $ticket->id,
                    'status_from' => 'in_progress',
                    'status_to' => 'resolved',
                    'changed_by_id' => $teknisi->id,
                    'notes' => 'Issue resolved. Awaiting user confirmation.',
                    'created_at' => $currentDate,
                ]);

                // Simulasi penggunaan sparepart/komponen
                if ($faker->boolean(60)) { // 60% peluang tiket butuh sparepart
                    $usedComponents = $faker->randomElements($components, $faker->numberBetween(1, 2));
                    foreach ($usedComponents as $component) {
                        $qty = $faker->numberBetween(1, 2);

                        // Kurangi stok di master data
                        $component->decrement('stock', $qty);

                        // Attach ke pivot table component_ticket
                        $ticket->components()->attach($component->id, [
                            'quantity' => $qty,
                            'notes' => 'Replaced faulty ' . $component->name
                        ]);
                    }
                }
            }

            if ($finalStatus === 'closed') {
                $currentDate->addDays($faker->numberBetween(1, 3)); // Waktu konfirmasi

                tickets_logs::create([
                    'ticket_id' => $ticket->id,
                    'status_from' => 'resolved',
                    'status_to' => 'closed',
                    'changed_by_id' => clone $faker->randomElement([$ticket->user_id, $admin->id]),
                    'notes' => 'Ticket closed successfully.',
                    'created_at' => $currentDate,
                ]);
            }

            // Set update_at terakhir pada tiket berdasarkan log terakhir
            $ticket->update(['updated_at' => $currentDate]);
        }
    }
}
