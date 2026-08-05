<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\GambarProduk;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        // 2. Create Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@ghezkakue.com'],
            [
                'nama' => 'Super Admin',
                'password' => Hash::make('password123'),
                'nomor_whatsapp' => '081234567890',
            ]
        );
        if (!$admin->hasRole('Admin')) {
            $admin->assignRole($adminRole);
        }

        // 3. Create Kategori
        $kategoris = [
            ['nama_kategori' => 'Kue Kering', 'slug' => 'kue-kering', 'deskripsi' => 'Aneka kue kering lezat untuk camilan.'],
            ['nama_kategori' => 'Kue Basah', 'slug' => 'kue-basah', 'deskripsi' => 'Aneka kue basah tradisional dan modern.'],
            ['nama_kategori' => 'Roti & Pastry', 'slug' => 'roti-pastry', 'deskripsi' => 'Roti dan pastry fresh dari oven.'],
            ['nama_kategori' => 'Snack Asin', 'slug' => 'snack-asin', 'deskripsi' => 'Cemilan gurih dan asin favorit.'],
            ['nama_kategori' => 'Minuman Segar', 'slug' => 'minuman-segar', 'deskripsi' => 'Minuman segar pelengkap cemilan.'],
            ['nama_kategori' => 'Hampers', 'slug' => 'hampers', 'deskripsi' => 'Bingkisan cantik untuk orang tersayang.'],
        ];

        foreach ($kategoris as $kat) {
            Kategori::firstOrCreate(['slug' => $kat['slug']], $kat);
        }

        $kueKeringId = Kategori::where('slug', 'kue-kering')->first()->id;
        $kueBasahId = Kategori::where('slug', 'kue-basah')->first()->id;
        $snackAsinId = Kategori::where('slug', 'snack-asin')->first()->id;

        // 4. Create Produk
        $produks = [
            [
                'kategori_id' => $kueKeringId,
                'kode_produk' => 'PRD-NASTAR',
                'nama_produk' => 'Nastar Keju Premium',
                'slug' => 'nastar-keju-premium',
                'deskripsi' => 'Nastar dengan selai nanas asli dan taburan keju melimpah. Dibuat dengan mentega premium.',
                'harga' => 85000,
                'stok' => 50,
                'berat' => 500,
                'produk_unggulan' => true,
                'gambar' => 'https://images.unsplash.com/photo-1599814420803-0ec3da30aee6?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'kategori_id' => $kueKeringId,
                'kode_produk' => 'PRD-KASTG',
                'nama_produk' => 'Kastengel Keju Edam',
                'slug' => 'kastengel-keju-edam',
                'deskripsi' => 'Kastengel renyah dengan full keju edam kualitas terbaik.',
                'harga' => 95000,
                'stok' => 30,
                'berat' => 450,
                'produk_unggulan' => true,
                'gambar' => 'https://images.unsplash.com/photo-1621236378699-8597faa6a01e?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'kategori_id' => $kueBasahId,
                'kode_produk' => 'PRD-LMPR',
                'nama_produk' => 'Lemper Ayam Spesial',
                'slug' => 'lemper-ayam-spesial',
                'deskripsi' => 'Lemper ketan pulen dengan isian ayam suwir bumbu rahasia yang melimpah.',
                'harga' => 6000,
                'stok' => 100,
                'berat' => 50,
                'produk_unggulan' => false,
                'gambar' => 'https://images.unsplash.com/photo-1534353436294-0dbd4bdac845?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'kategori_id' => $kueBasahId,
                'kode_produk' => 'PRD-RISOL',
                'nama_produk' => 'Risoles Mayo Smoked Beef',
                'slug' => 'risoles-mayo-smoked-beef',
                'deskripsi' => 'Risoles renyah di luar lumer di dalam dengan isian mayo, telur, dan smoked beef.',
                'harga' => 7500,
                'stok' => 120,
                'berat' => 60,
                'produk_unggulan' => true,
                'gambar' => 'https://images.unsplash.com/photo-1626074964464-f6556e828d11?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'kategori_id' => $snackAsinId,
                'kode_produk' => 'PRD-CRMB',
                'nama_produk' => 'Keripik Tempe Renyah',
                'slug' => 'keripik-tempe-renyah',
                'deskripsi' => 'Keripik tempe tipis dan renyah dengan bumbu ketumbar yang khas.',
                'harga' => 25000,
                'stok' => 80,
                'berat' => 250,
                'produk_unggulan' => false,
                'gambar' => 'https://images.unsplash.com/photo-1599490659213-e2b9527bd08c?auto=format&fit=crop&w=800&q=80'
            ],
        ];

        foreach ($produks as $prod) {
            $gambarUrl = $prod['gambar'];
            unset($prod['gambar']);
            
            $produk = Produk::firstOrCreate(['slug' => $prod['slug']], $prod);

            // Fetch image from URL and save to local storage (mocking for seeder)
            // Instead of actually downloading, we just save the remote URL directly 
            // since we updated the Blade to handle remote URLs if they contain "http"
            
            if ($produk->wasRecentlyCreated) {
                try {
                    $contents = file_get_contents($gambarUrl);
                    $filename = 'produk/' . Str::random(10) . '.jpg';
                    \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $contents);
                    
                    GambarProduk::create([
                        'produk_id' => $produk->id,
                        'nama_file' => 'dummy_image.jpg',
                        'path_gambar' => $filename,
                        'urutan' => 0
                    ]);
                } catch (\Exception $e) {
                    // fallback if download fails
                    GambarProduk::create([
                        'produk_id' => $produk->id,
                        'nama_file' => 'dummy_image.jpg',
                        'path_gambar' => $gambarUrl, // this might break Storage::url but it's a fallback
                        'urutan' => 0
                    ]);
                }
            }
        }

        // 5. Create 10 Users and some Orders
        $faker = \Faker\Factory::create('id_ID');
        $produksList = Produk::all();

        for ($i = 1; $i <= 10; $i++) {
            $user = User::firstOrCreate(
                ['email' => "user{$i}@example.com"],
                [
                    'nama' => $faker->name,
                    'password' => Hash::make('password'),
                    'nomor_whatsapp' => '08' . $faker->randomNumber(8, true),
                    'alamat' => $faker->address,
                ]
            );
            
            if (!$user->hasRole('User')) {
                $user->assignRole($userRole);
            }

            // Create 1-3 orders for each user if they don't have any
            if ($user->orders()->count() == 0) {
                $numOrders = rand(1, 3);
                for ($j = 0; $j < $numOrders; $j++) {
                    $statusList = ['menunggu_pembayaran', 'diproses', 'sedang_dibuat', 'siap_diambil', 'dikirim', 'selesai', 'dibatalkan'];
                    $status = $statusList[array_rand($statusList)];
                    $createdAt = now()->subDays(rand(1, 30));
                    
                    $order = \App\Models\Order::create([
                        'user_id' => $user->id,
                        'nomor_invoice' => 'INV-' . $createdAt->format('Ymd') . '-' . strtoupper(Str::random(5)),
                        'nama_penerima' => $user->nama,
                        'nomor_whatsapp' => $user->nomor_whatsapp,
                        'alamat_pengiriman' => $user->alamat,
                        'catatan' => $faker->sentence,
                        'subtotal' => 0,
                        'ongkir' => 15000,
                        'total_bayar' => 0,
                        'status_pesanan' => $status,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);

                    $numItems = rand(1, 4);
                    $subtotal = 0;
                    for ($k = 0; $k < $numItems; $k++) {
                        $prod = $produksList->random();
                        $qty = rand(1, 5);
                        $itemSubtotal = $prod->harga * $qty;
                        $subtotal += $itemSubtotal;

                        \App\Models\OrderItem::create([
                            'order_id' => $order->id,
                            'produk_id' => $prod->id,
                            'nama_produk' => $prod->nama_produk,
                            'harga' => $prod->harga,
                            'jumlah' => $qty,
                            'subtotal' => $itemSubtotal,
                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]);
                    }

                    $totalBayar = $subtotal + $order->ongkir;
                    $order->update([
                        'subtotal' => $subtotal,
                        'total_bayar' => $totalBayar,
                    ]);

                    if (in_array($status, ['diproses', 'sedang_dibuat', 'siap_diambil', 'dikirim', 'selesai'])) {
                        \App\Models\Payment::create([
                            'order_id' => $order->id,
                            'metode_pembayaran' => 'bank_transfer',
                            'snap_token' => Str::random(20),
                            'transaction_id' => Str::random(15),
                            'order_id_midtrans' => $order->nomor_invoice,
                            'gross_amount' => $totalBayar,
                            'status_pembayaran' => 'settlement',
                            'waktu_pembayaran' => $createdAt->copy()->addMinutes(rand(10, 60)),
                            'response_midtrans' => ['status' => 'settlement'],
                            'created_at' => $createdAt,
                            'updated_at' => $createdAt,
                        ]);
                    }
                }
            }
        }
    }
}
