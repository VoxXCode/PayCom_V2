<?php

namespace Database\Seeders;

use App\Models\BuildItem;
use App\Models\Component;
use App\Models\PcBuild;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Akun Demo Autentikasi JWT (Password: password123)
        $admin = User::updateOrCreate(
            ['email' => 'admin@paycom.id'],
            [
                'name'     => 'Admin PayCom',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        $member = User::updateOrCreate(
            ['email' => 'user@paycom.id'],
            [
                'name'     => 'Himam Perakit',
                'password' => Hash::make('password123'),
                'role'     => 'user',
            ]
        );

        // 2. Seed 40 Komponen Hardware Pasar Indonesia
        $components = [
            // CPU (8)
            ['slug' => 'cpu-intel-i3-12100f', 'type' => 'cpu', 'name' => 'Intel Core i3-12100F (Tray + Cooler)', 'base_price' => 1350000, 'socket' => 'LGA1700', 'tdp' => 58, 'has_igpu' => false, 'specs_summary' => '4 Core / 8 Thread, 3.3 GHz - 4.3 GHz, TDP 58W, No iGPU'],
            ['slug' => 'cpu-intel-i5-12400f', 'type' => 'cpu', 'name' => 'Intel Core i5-12400F Box', 'base_price' => 1950000, 'socket' => 'LGA1700', 'tdp' => 65, 'has_igpu' => false, 'specs_summary' => '6 Core / 12 Thread, 2.5 GHz - 4.4 GHz, TDP 65W, No iGPU'],
            ['slug' => 'cpu-intel-i5-13400', 'type' => 'cpu', 'name' => 'Intel Core i5-13400 Box (with UHD 730)', 'base_price' => 3450000, 'socket' => 'LGA1700', 'tdp' => 65, 'has_igpu' => true, 'specs_summary' => '10 Core / 16 Thread, 2.5 GHz - 4.6 GHz, TDP 65W, Intel UHD 730'],
            ['slug' => 'cpu-intel-i7-14700kf', 'type' => 'cpu', 'name' => 'Intel Core i7-14700KF Box', 'base_price' => 6450000, 'socket' => 'LGA1700', 'tdp' => 125, 'has_igpu' => false, 'specs_summary' => '20 Core / 28 Thread, Up to 5.6 GHz, TDP 125W, No iGPU'],
            ['slug' => 'cpu-amd-r5-5600', 'type' => 'cpu', 'name' => 'AMD Ryzen 5 5600 Box (with Wraith Stealth)', 'base_price' => 1750000, 'socket' => 'AM4', 'tdp' => 65, 'has_igpu' => false, 'specs_summary' => '6 Core / 12 Thread, 3.5 GHz - 4.4 GHz, TDP 65W, No iGPU'],
            ['slug' => 'cpu-amd-r5-5600g', 'type' => 'cpu', 'name' => 'AMD Ryzen 5 5600G Box (with Radeon Graphics)', 'base_price' => 1900000, 'socket' => 'AM4', 'tdp' => 65, 'has_igpu' => true, 'specs_summary' => '6 Core / 12 Thread, 3.9 GHz - 4.4 GHz, TDP 65W, Vega 7 iGPU'],
            ['slug' => 'cpu-amd-r5-7600', 'type' => 'cpu', 'name' => 'AMD Ryzen 5 7600 Box (with Radeon Graphics)', 'base_price' => 3250000, 'socket' => 'AM5', 'tdp' => 65, 'has_igpu' => true, 'specs_summary' => '6 Core / 12 Thread, 3.8 GHz - 5.1 GHz, TDP 65W, Radeon RDNA2 iGPU'],
            ['slug' => 'cpu-amd-r7-7800x3d', 'type' => 'cpu', 'name' => 'AMD Ryzen 7 7800X3D Box', 'base_price' => 6800000, 'socket' => 'AM5', 'tdp' => 120, 'has_igpu' => true, 'specs_summary' => '8 Core / 16 Thread, 3D V-Cache, 4.2 GHz - 5.0 GHz, TDP 120W, Radeon iGPU'],

            // Motherboard (9)
            ['slug' => 'mobo-asrock-h610m-hdv', 'type' => 'motherboard', 'name' => 'ASRock H610M-HDV/M.2', 'base_price' => 1100000, 'socket' => 'LGA1700', 'form_factor' => 'mATX', 'ram_type' => 'DDR4', 'specs_summary' => 'Socket LGA1700, mATX, 2x DDR4 Slot, PCIe 4.0, M.2 NVMe'],
            ['slug' => 'mobo-msi-pro-b760m-p-ddr4', 'type' => 'motherboard', 'name' => 'MSI PRO B760M-P DDR4', 'base_price' => 1650000, 'socket' => 'LGA1700', 'form_factor' => 'mATX', 'ram_type' => 'DDR4', 'specs_summary' => 'Socket LGA1700, mATX, 4x DDR4 Slot, 2x M.2 PCIe 4.0'],
            ['slug' => 'mobo-asus-prime-b760-plus-ddr5', 'type' => 'motherboard', 'name' => 'ASUS Prime B760-PLUS DDR5', 'base_price' => 2600000, 'socket' => 'LGA1700', 'form_factor' => 'ATX', 'ram_type' => 'DDR5', 'specs_summary' => 'Socket LGA1700, ATX, 4x DDR5 Slot, 3x M.2 PCIe 4.0, USB Type-C'],
            ['slug' => 'mobo-asrock-b760i-lightning-wifi', 'type' => 'motherboard', 'name' => 'ASRock B760I Lightning WiFi Mini-ITX', 'base_price' => 2950000, 'socket' => 'LGA1700', 'form_factor' => 'ITX', 'ram_type' => 'DDR5', 'specs_summary' => 'Socket LGA1700, Mini-ITX, 2x DDR5 Slot, Wi-Fi 6E, Ultra Compact'],
            ['slug' => 'mobo-asrock-b450m-hdv', 'type' => 'motherboard', 'name' => 'ASRock B450M-HDV R4.0', 'base_price' => 850000, 'socket' => 'AM4', 'form_factor' => 'mATX', 'ram_type' => 'DDR4', 'specs_summary' => 'Socket AM4, mATX, 2x DDR4 Slot, 1x Ultra M.2, Hemat Budget'],
            ['slug' => 'mobo-msi-b550m-pro-vdh-wifi', 'type' => 'motherboard', 'name' => 'MSI B550M PRO-VDH WiFi', 'base_price' => 1600000, 'socket' => 'AM4', 'form_factor' => 'mATX', 'ram_type' => 'DDR4', 'specs_summary' => 'Socket AM4, mATX, 4x DDR4 Slot, PCIe 4.0, Wi-Fi AC onboard'],
            ['slug' => 'mobo-asrock-b650m-hdv-m2', 'type' => 'motherboard', 'name' => 'ASRock B650M-HDV/M.2', 'base_price' => 2050000, 'socket' => 'AM5', 'form_factor' => 'mATX', 'ram_type' => 'DDR5', 'specs_summary' => 'Socket AM5, mATX, 2x DDR5 Slot, Blazing M.2 Gen5, VRM 8+2+1'],
            ['slug' => 'mobo-gigabyte-b650-aorus-elite-ax', 'type' => 'motherboard', 'name' => 'Gigabyte B650 AORUS ELITE AX', 'base_price' => 3850000, 'socket' => 'AM5', 'form_factor' => 'ATX', 'ram_type' => 'DDR5', 'specs_summary' => 'Socket AM5, ATX, 4x DDR5 Slot, Wi-Fi 6E, PCIe 5.0 M.2, Heavy Heatsink'],
            ['slug' => 'mobo-asus-rog-strix-b650i-gaming-wifi', 'type' => 'motherboard', 'name' => 'ASUS ROG STRIX B650E-I GAMING WIFI Mini-ITX', 'base_price' => 4950000, 'socket' => 'AM5', 'form_factor' => 'ITX', 'ram_type' => 'DDR5', 'specs_summary' => 'Socket AM5, Mini-ITX, 2x DDR5 Slot, PCIe 5.0 Ready, Wi-Fi 6E'],

            // RAM (4)
            ['slug' => 'ram-team-elite-plus-16gb-ddr4', 'type' => 'ram', 'name' => 'Team Elite Plus Black 16GB (2x8GB) DDR4 3200MHz', 'base_price' => 520000, 'ram_type' => 'DDR4', 'capacity_gb' => 16, 'speed_mhz' => 3200, 'specs_summary' => '16GB Kit (2x8GB), DDR4 3200MHz, CL22, Heatspreader'],
            ['slug' => 'ram-corsair-vengeance-lpx-32gb-ddr4', 'type' => 'ram', 'name' => 'Corsair Vengeance LPX 32GB (2x16GB) DDR4 3200MHz', 'base_price' => 1120000, 'ram_type' => 'DDR4', 'capacity_gb' => 32, 'speed_mhz' => 3200, 'specs_summary' => '32GB Kit (2x16GB), DDR4 3200MHz, Low Profile Heatsink'],
            ['slug' => 'ram-kingston-fury-beast-16gb-ddr5', 'type' => 'ram', 'name' => 'Kingston FURY Beast 16GB (2x8GB) DDR5 5600MHz', 'base_price' => 980000, 'ram_type' => 'DDR5', 'capacity_gb' => 16, 'speed_mhz' => 5600, 'specs_summary' => '16GB Kit (2x8GB), DDR5 5600MHz, Intel XMP 3.0 & AMD EXPO'],
            ['slug' => 'ram-corsair-vengeance-32gb-ddr5-6000', 'type' => 'ram', 'name' => 'Corsair Vengeance 32GB (2x16GB) DDR5 6000MHz CL36', 'base_price' => 1750000, 'ram_type' => 'DDR5', 'capacity_gb' => 32, 'speed_mhz' => 6000, 'specs_summary' => '32GB Kit (2x16GB), DDR5 6000MHz, Optimal untuk AM5 / Intel 13th-14th'],

            // GPU (6)
            ['slug' => 'gpu-none', 'type' => 'gpu', 'name' => 'Tanpa VGA Card Tambahan (Gunakan Grafis Internal CPU)', 'base_price' => 0, 'tdp' => 0, 'specs_summary' => 'Mengandalkan iGPU bawaan prosesor (Pastikan prosesor memiliki iGPU)'],
            ['slug' => 'gpu-amd-rx-6600-8gb', 'type' => 'gpu', 'name' => 'Sapphire Pulse AMD Radeon RX 6600 8GB GDDR6', 'base_price' => 3250000, 'tdp' => 132, 'specs_summary' => '8GB GDDR6, 128-bit, TDP 132W, Rekomendasi Gaming 1080p Hemat Daya'],
            ['slug' => 'gpu-nvidia-rtx-3050-6gb', 'type' => 'gpu', 'name' => 'ZOTAC GAMING GeForce RTX 3050 6GB GDDR6', 'base_price' => 2650000, 'tdp' => 70, 'specs_summary' => '6GB GDDR6, TDP 70W, Tanpa kabel power tambahan PCIe'],
            ['slug' => 'gpu-nvidia-rtx-4060-8gb', 'type' => 'gpu', 'name' => 'Colorful GeForce RTX 4060 NB DUO 8GB GDDR6', 'base_price' => 4850000, 'tdp' => 115, 'specs_summary' => '8GB GDDR6, TDP 115W, DLSS 3 Frame Generation, Sangat Efisien'],
            ['slug' => 'gpu-nvidia-rtx-4070-super-12gb', 'type' => 'gpu', 'name' => 'ZOTAC GAMING GeForce RTX 4070 SUPER Twin Edge 12GB', 'base_price' => 10250000, 'tdp' => 220, 'specs_summary' => '12GB GDDR6X, TDP 220W, Performa 1440p Ultra & Ray Tracing'],
            ['slug' => 'gpu-amd-rx-7800-xt-16gb', 'type' => 'gpu', 'name' => 'PowerColor Hellhound Radeon RX 7800 XT 16GB', 'base_price' => 8950000, 'tdp' => 263, 'specs_summary' => '16GB GDDR6, 256-bit, TDP 263W, VRAM Besar untuk Rendering & 1440p'],

            // Storage (4)
            ['slug' => 'storage-kioxia-exceria-g2-500gb', 'type' => 'storage', 'name' => 'Kioxia Exceria G2 500GB NVMe M.2 SSD', 'base_price' => 540000, 'tdp' => 5, 'specs_summary' => '500GB M.2 2280 PCIe 3.0, Read up to 2,100 MB/s with DRAM'],
            ['slug' => 'storage-adata-legend-850-1tb', 'type' => 'storage', 'name' => 'ADATA Legend 850 LITE 1TB PCIe Gen4 x4 NVMe M.2', 'base_price' => 1050000, 'tdp' => 6, 'specs_summary' => '1TB M.2 NVMe Gen4, Read up to 5,000 MB/s, Dilengkapi Heatsink Tipis'],
            ['slug' => 'storage-samsung-980-pro-1tb', 'type' => 'storage', 'name' => 'Samsung 980 PRO 1TB PCIe 4.0 NVMe M.2 SSD', 'base_price' => 1650000, 'tdp' => 7, 'specs_summary' => '1TB M.2 NVMe Gen4 Flagship, Read up to 7,000 MB/s, DRAM Cache'],
            ['slug' => 'storage-lexar-ns100-512gb-sata', 'type' => 'storage', 'name' => 'Lexar NS100 512GB 2.5 inch SATA III SSD', 'base_price' => 430000, 'tdp' => 4, 'specs_summary' => '512GB 2.5" SATA III, Kecepatan hingga 550 MB/s'],

            // PSU (5)
            ['slug' => 'psu-fsp-hv-pro-550w', 'type' => 'psu', 'name' => 'FSP HV PRO 550W 80+ Bronze', 'base_price' => 630000, 'wattage' => 550, 'specs_summary' => '550 Watt, 80 Plus Bronze Certified, Flat Black Cable'],
            ['slug' => 'psu-deepcool-pk650d-650w', 'type' => 'psu', 'name' => 'DeepCool PK650D 650W 80+ Bronze', 'base_price' => 770000, 'wattage' => 650, 'specs_summary' => '650 Watt, 80 Plus Bronze, ErP Lot 3 2014, Proteksi Lengkap OVP/SCP/OPP'],
            ['slug' => 'psu-corsair-cx750-750w', 'type' => 'psu', 'name' => 'Corsair CX750 750W 80+ Bronze', 'base_price' => 1050000, 'wattage' => 750, 'specs_summary' => '750 Watt, 80 Plus Bronze, Single +12V Rail, Kipas 120mm Hening'],
            ['slug' => 'psu-seasonic-focus-gx750-gold', 'type' => 'psu', 'name' => 'Seasonic FOCUS GX-750 750W 80+ Gold Fully Modular', 'base_price' => 1850000, 'wattage' => 750, 'specs_summary' => '750 Watt, 80 Plus Gold, Full Modular, Garansi Resmi 10 Tahun'],
            ['slug' => 'psu-msi-mag-a850gl-850w-pcie5', 'type' => 'psu', 'name' => 'MSI MAG A850GL PCIE5 850W 80+ Gold ATX 3.0', 'base_price' => 1890000, 'wattage' => 850, 'specs_summary' => '850 Watt, 80 Plus Gold, Native 16-pin 12V-2x6 PCIe 5.0, Full Modular'],

            // Case (4)
            ['slug' => 'case-paradox-gaming-trinity-matx', 'type' => 'case', 'name' => 'Paradox Gaming Trinity (mATX / Mini-ITX)', 'base_price' => 360000, 'supported_form_factors' => 'mATX,ITX', 'specs_summary' => 'Mendukung Motherboard mATX dan Mini-ITX, Tempered Glass samping, 2x USB 2.0 + 1x USB 3.0'],
            ['slug' => 'case-cube-gaming-byron-atx', 'type' => 'case', 'name' => 'Cube Gaming Byron Mesh Black (ATX / mATX / ITX)', 'base_price' => 450000, 'supported_form_factors' => 'ATX,mATX,ITX', 'specs_summary' => 'Mendukung ATX, mATX, ITX, Front Mesh High Airflow, Free 3 Fan 120mm'],
            ['slug' => 'case-montech-air-903-base-atx', 'type' => 'case', 'name' => 'Montech AIR 903 BASE Black (E-ATX / ATX / mATX / ITX)', 'base_price' => 880000, 'supported_form_factors' => 'ATX,mATX,ITX', 'specs_summary' => 'Support ATX & mATX, Clearance GPU hingga 400mm, USB Type-C Depan'],
            ['slug' => 'case-jonsbo-t8-plus-itx', 'type' => 'case', 'name' => 'Jonsbo T8 Plus Aluminium Mini-ITX Portable', 'base_price' => 990000, 'supported_form_factors' => 'ITX', 'specs_summary' => 'Hanya mendukung Motherboard Mini-ITX (Khusus rakitan mini kompak)'],
        ];

        $bySlug = [];
        foreach ($components as $comp) {
            $row = Component::updateOrCreate(
                ['slug' => $comp['slug']],
                array_merge([
                    'tdp'                    => 0,
                    'has_igpu'               => false,
                    'socket'                 => null,
                    'form_factor'            => null,
                    'ram_type'               => null,
                    'capacity_gb'            => null,
                    'speed_mhz'              => null,
                    'wattage'                => null,
                    'supported_form_factors' => null,
                    'is_custom'              => false,
                ], $comp)
            );
            $bySlug[$row->slug] = $row;
        }

        // 3. Seed 3 Contoh Rakitan PC Tersimpan (Player One, Two, Three)
        $builds = [
            [
                'user_id'              => $admin->id,
                'build_name'           => 'PC-1 Esports & Casual 1080p',
                'builder_name'         => 'Dicky_208',
                'purpose'              => 'Gaming',
                'notes'                => 'Rakitan efisien dan hemat daya untuk game kompetitif 1080p (Valorant, CS2, Dota 2) dengan budget ramah mahasiswa.',
                'total_price'          => 7750000,
                'total_wattage'        => 240,
                'recommended_psu'      => 400,
                'compatibility_status' => '100% Kompatibel',
                'items'                => [
                    'cpu'         => 'cpu-intel-i3-12100f',
                    'motherboard' => 'mobo-asrock-h610m-hdv',
                    'ram'         => 'ram-team-elite-plus-16gb-ddr4',
                    'gpu'         => 'gpu-amd-rx-6600-8gb',
                    'storage'     => 'storage-kioxia-exceria-g2-500gb',
                    'psu'         => 'psu-fsp-hv-pro-550w',
                    'case'        => 'case-paradox-gaming-trinity-matx',
                ],
            ],
            [
                'user_id'              => $admin->id,
                'build_name'           => 'PC-2 Sweet Spot Gaming 1440p',
                'builder_name'         => 'Devano_211',
                'purpose'              => 'Gaming',
                'notes'                => 'Kombinasi Intel Core i5-12400F, RTX 4060 DLSS 3, dan RAM 32GB untuk gaming 1440p ultra serta editing video.',
                'total_price'          => 11840000,
                'total_wattage'        => 230,
                'recommended_psu'      => 350,
                'compatibility_status' => '100% Kompatibel',
                'items'                => [
                    'cpu'         => 'cpu-intel-i5-12400f',
                    'motherboard' => 'mobo-msi-pro-b760m-p-ddr4',
                    'ram'         => 'ram-corsair-vengeance-lpx-32gb-ddr4',
                    'gpu'         => 'gpu-nvidia-rtx-4060-8gb',
                    'storage'     => 'storage-adata-legend-850-1tb',
                    'psu'         => 'psu-deepcool-pk650d-650w',
                    'case'        => 'case-cube-gaming-byron-atx',
                ],
            ],
            [
                'user_id'              => $member->id,
                'build_name'           => 'PC-3 Flagship 4K & Creator Station',
                'builder_name'         => 'Himam_179',
                'purpose'              => 'Editing & 3D',
                'notes'                => 'Konfigurasi performa tinggi Ryzen 7 7800X3D + RTX 4070 SUPER + DDR5 6000MHz untuk rendering 3D & 4K.',
                'total_price'          => 27030000,
                'total_wattage'        => 390,
                'recommended_psu'      => 600,
                'compatibility_status' => '100% Kompatibel',
                'items'                => [
                    'cpu'         => 'cpu-amd-r7-7800x3d',
                    'motherboard' => 'mobo-gigabyte-b650-aorus-elite-ax',
                    'ram'         => 'ram-corsair-vengeance-32gb-ddr5-6000',
                    'gpu'         => 'gpu-nvidia-rtx-4070-super-12gb',
                    'storage'     => 'storage-samsung-980-pro-1tb',
                    'psu'         => 'psu-seasonic-focus-gx750-gold',
                    'case'        => 'case-montech-air-903-base-atx',
                ],
            ],
        ];

        foreach ($builds as $bData) {
            $items = $bData['items'];
            unset($bData['items']);

            $build = PcBuild::updateOrCreate(
                ['build_name' => $bData['build_name']],
                $bData
            );

            foreach ($items as $cat => $slug) {
                if (!isset($bySlug[$slug])) {
                    continue;
                }
                BuildItem::updateOrCreate(
                    ['build_id' => $build->id, 'category' => $cat],
                    ['component_id' => $bySlug[$slug]->id, 'custom_price' => null]
                );
            }
        }
    }
}
