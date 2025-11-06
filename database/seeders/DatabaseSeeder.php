<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Location;
use App\Models\ProductLocation;
use App\Models\Mutation;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1️⃣ Buat User
            $admin = User::factory()->create([
                'name' => 'Admin Tester',
                'email' => 'admin@test.com',
                'password' => bcrypt('password'),
            ]);
            User::factory(3)->create();

            // 2️⃣ Buat Product & Location
            $products = Product::factory(5)->create();
            $locations = Location::factory(3)->create();

            // 3️⃣ Buat relasi ProductLocation pivot
            foreach ($products as $product) {
                foreach ($locations->random(2) as $loc) {
                    ProductLocation::create([
                        'product_id' => $product->id,
                        'location_id' => $loc->id,
                        'stok' => rand(20, 100),
                    ]);
                }
            }

            // 4️⃣ Buat Mutasi (stok masuk/keluar)
            $allPivot = ProductLocation::all();

            foreach ($allPivot as $pl) {
                // generate beberapa mutasi in/out
                for ($i = 0; $i < 3; $i++) {
                    $jenis = fake()->randomElement(['in', 'out']);
                    $jumlah = rand(1, 10);

                    // Pastikan stok tidak minus
                    if ($jenis === 'out' && $pl->stok - $jumlah < 0) continue;

                    // Update stok
                    $pl->stok += ($jenis === 'in') ? $jumlah : -$jumlah;
                    $pl->save();

                    Mutation::create([
                        'tanggal' => now()->subDays(rand(1, 30)),
                        'jenis_mutasi' => $jenis,
                        'jumlah' => $jumlah,
                        'keterangan' => $jenis === 'in' ? 'Restok otomatis' : 'Penjualan otomatis',
                        'user_id' => User::inRandomOrder()->first()->id,
                        'product_location_id' => $pl->id,
                    ]);
                }
            }
        });

        $this->command->info('✅ Seeder selesai! Data dummy berhasil dibuat.');
        $this->command->info('🔑 Login admin: admin@test.com | password: password');
    }
}
