<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cms\Brand;
use App\Models\Cms\Device;
use App\Models\Cms\ServiceNote;
use App\Models\Cms\pelanggan;
use Carbon\Carbon;

class ServiceCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample brands
        $brands = [
            ['name' => 'ASUS', 'description' => 'ASUS Laptops', 'status' => 1],
            ['name' => 'HP', 'description' => 'HP Laptops', 'status' => 1],
            ['name' => 'Dell', 'description' => 'Dell Laptops', 'status' => 1],
            ['name' => 'Lenovo', 'description' => 'Lenovo Laptops', 'status' => 1],
            ['name' => 'Acer', 'description' => 'Acer Laptops', 'status' => 1],
        ];

        foreach ($brands as $brandData) {
            Brand::create($brandData);
        }

        // Get existing customers or create some if none exist
        $customers = pelanggan::all();
        if ($customers->count() == 0) {
            $sampleCustomers = [
                [
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'phone' => '081234567890',
                    'address' => 'Jakarta Selatan'
                ],
                [
                    'name' => 'Jane Smith',
                    'email' => 'jane@example.com', 
                    'phone' => '081234567891',
                    'address' => 'Jakarta Barat'
                ],
                [
                    'name' => 'Bob Johnson',
                    'email' => 'bob@example.com',
                    'phone' => '081234567892', 
                    'address' => 'Jakarta Utara'
                ]
            ];

            foreach ($sampleCustomers as $customerData) {
                pelanggan::create($customerData);
            }
            $customers = pelanggan::all();
        }

        $brands = Brand::all();
        $statuses = ['baru_masuk', 'sedang_dikerjakan', 'selesai'];
        
        // Create sample devices
        for ($i = 1; $i <= 15; $i++) {
            $customer = $customers->random();
            $brand = $brands->random();
            $status = $statuses[array_rand($statuses)];
            $finalCost = rand(150000, 700000);
            
            $device = Device::create([
                'service_number' => 'SRV-2025-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'brand_id' => $brand->id,
                'device_name' => $brand->name . ' ' . ['VivoBook', 'ThinkPad', 'Pavilion', 'Inspiron', 'Swift'][array_rand(['VivoBook', 'ThinkPad', 'Pavilion', 'Inspiron', 'Swift'])],
                'serial_number' => 'SN' . rand(100000, 999999),
                'complaint' => [
                    'Laptop tidak bisa nyala',
                    'Layar bergaris',
                    'Keyboard rusak',
                    'Battery tidak bisa di charge',
                    'Overheating',
                    'Wi-Fi tidak connect',
                    'Speaker tidak bunyi',
                    'Touchpad tidak responsif'
                ][array_rand([
                    'Laptop tidak bisa nyala',
                    'Layar bergaris', 
                    'Keyboard rusak',
                    'Battery tidak bisa di charge',
                    'Overheating',
                    'Wi-Fi tidak connect',
                    'Speaker tidak bunyi',
                    'Touchpad tidak responsif'
                ])],
                'accessories' => rand(0, 1) ? 'Charger, Mouse' : 'Charger',
                'condition_notes' => 'Kondisi fisik baik',
                'date_received' => Carbon::now()->subDays(rand(1, 30)),
                'estimated_completion' => Carbon::now()->addDays(rand(3, 7)),
                'status' => $status,
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
                'updated_at' => Carbon::now()->subDays(rand(0, 5))
            ]);

            // Create service note if status is completed
            if ($status == 'selesai') {
                $partsCost = rand(100000, 500000);
                $laborCost = rand(50000, 200000);
                
                ServiceNote::create([
                    'note_number' => 'NOTE-2025-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'device_id' => $device->id,
                    'diagnosis' => 'Masalah pada ' . explode(' ', $device->complaint)[0],
                    'actions_taken' => 'Perbaikan dan penggantian komponen',
                    'parts_used' => rand(0, 1) ? 'RAM, SSD' : 'Battery',
                    'parts_cost' => $partsCost,
                    'labor_cost' => $laborCost,
                    'total_cost' => $partsCost + $laborCost,
                    'final_cost' => $finalCost,
                    'technician_notes' => 'Perbaikan selesai, testing OK',
                    'completion_date' => Carbon::now()->subDays(rand(0, 5))
                ]);
            }
        }
    }
}
