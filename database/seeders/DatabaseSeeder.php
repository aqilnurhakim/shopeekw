<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Marketplace',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081111111111',
                'address' => 'Kantor pusat marketplace',
            ]
        );

        $buyer = User::updateOrCreate(
            ['email' => 'buyer@example.com'],
            [
                'name' => 'Pembeli Demo',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'phone' => '082222222222',
                'address' => 'Jl. Mawar No. 10, Jakarta',
            ]
        );

        $categories = collect([
            ['name' => 'Elektronik', 'description' => 'Produk teknologi dan aksesoris.'],
            ['name' => 'Fashion', 'description' => 'Pakaian dan perlengkapan harian.'],
            ['name' => 'Rumah Tangga', 'description' => 'Produk kebutuhan rumah.'],
            ['name' => 'Kecantikan', 'description' => 'Perawatan diri sederhana.'],
            ['name' => 'Makanan', 'description' => 'Produk makanan ringan dan kebutuhan harian.'],
        ])->map(function ($item) {
            return Category::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                ['name' => $item['name'], 'description' => $item['description']]
            );
        })->keyBy('name');

        $products = [
            ['Elektronik', 'Mouse Wireless Pro', 'Mouse wireless responsif untuk kerja, kuliah, dan gaming ringan.', 85000, 25, 'https://images.unsplash.com/photo-1527814050087-3793815479db?q=80&w=900&auto=format&fit=crop'],
            ['Elektronik', 'Keyboard Compact', 'Keyboard ringkas dengan tombol nyaman untuk produktivitas harian.', 175000, 16, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?q=80&w=900&auto=format&fit=crop'],
            ['Fashion', 'Kaos Basic Cotton', 'Kaos cotton basic dengan bahan adem dan potongan kasual.', 59000, 50, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=900&auto=format&fit=crop'],
            ['Fashion', 'Totebag Canvas', 'Totebag canvas kuat untuk sekolah, kerja, dan belanja.', 45000, 40, 'https://images.unsplash.com/photo-1591561954557-26941169b49e?q=80&w=900&auto=format&fit=crop'],
            ['Rumah Tangga', 'Botol Minum Stainless', 'Botol minum stainless tahan lama dengan desain minimalis.', 72000, 30, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?q=80&w=900&auto=format&fit=crop'],
            ['Rumah Tangga', 'Lampu Meja Minimalis', 'Lampu meja untuk belajar dan bekerja dengan desain sederhana.', 99000, 13, 'https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?q=80&w=900&auto=format&fit=crop'],
            ['Kecantikan', 'Facial Wash Gentle', 'Sabun wajah lembut untuk penggunaan harian.', 38000, 60, 'https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?q=80&w=900&auto=format&fit=crop'],
            ['Kecantikan', 'Hand Cream Travel', 'Hand cream ukuran travel dengan aroma ringan.', 32000, 32, 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?q=80&w=900&auto=format&fit=crop'],
            ['Makanan', 'Kopi Susu Botol', 'Kopi susu botol rasa creamy untuk teman kerja.', 18000, 80, 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?q=80&w=900&auto=format&fit=crop'],
            ['Makanan', 'Cookies Cokelat', 'Cookies cokelat renyah untuk camilan keluarga.', 27000, 55, 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?q=80&w=900&auto=format&fit=crop'],
        ];

        foreach ($products as [$categoryName, $name, $description, $price, $stock, $image]) {
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'image_url' => $image,
                    'is_active' => true,
                ]
            );
        }

        if (Order::count() === 0) {
            $sampleProduct = Product::first();
            $order = Order::create([
                'user_id' => $buyer->id,
                'order_number' => 'ORD-DEMO-001',
                'status' => 'processing',
                'subtotal' => $sampleProduct->price * 2,
                'shipping_cost' => 10000,
                'grand_total' => ($sampleProduct->price * 2) + 10000,
                'payment_method' => 'cod',
                'buyer_name' => $buyer->name,
                'buyer_phone' => $buyer->phone,
                'shipping_address' => $buyer->address,
                'note' => 'Pesanan demo dari seeder.',
            ]);

            $order->items()->create([
                'product_id' => $sampleProduct->id,
                'product_name' => $sampleProduct->name,
                'price' => $sampleProduct->price,
                'quantity' => 2,
                'total' => $sampleProduct->price * 2,
            ]);
        }
    }
}
