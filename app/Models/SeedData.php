<?php
/**
 * Data Cadangan (Seed Fallback) Katalog Komponen & Rakitan PC PayCom BLD
 * Digunakan sebagai fallback cerdas saat MySQL server belum aktif di lingkungan lokal (Laragon/XAMPP).
 */

declare(strict_types=1);

namespace App\Models;

class SeedData
{
    /**
     * Mengambil 32 data komponen hardware standar pasar Indonesia.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getComponents(): array
    {
        return [
            // CPU (8)
            [
                'id' => 1, 'slug' => 'cpu-intel-i3-12100f', 'type' => 'cpu',
                'name' => 'Intel Core i3-12100F (Tray + Cooler)', 'base_price' => 1350000,
                'socket' => 'LGA1700', 'tdp' => 58, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '4 Core / 8 Thread, 3.3 GHz - 4.3 GHz, TDP 58W, No iGPU', 'is_custom' => 0,
            ],
            [
                'id' => 2, 'slug' => 'cpu-intel-i5-12400f', 'type' => 'cpu',
                'name' => 'Intel Core i5-12400F Box', 'base_price' => 1950000,
                'socket' => 'LGA1700', 'tdp' => 65, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '6 Core / 12 Thread, 2.5 GHz - 4.4 GHz, TDP 65W, No iGPU', 'is_custom' => 0,
            ],
            [
                'id' => 3, 'slug' => 'cpu-intel-i5-13400', 'type' => 'cpu',
                'name' => 'Intel Core i5-13400 Box (with UHD 730)', 'base_price' => 3450000,
                'socket' => 'LGA1700', 'tdp' => 65, 'has_igpu' => 1, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '10 Core / 16 Thread, 2.5 GHz - 4.6 GHz, TDP 65W, Intel UHD 730', 'is_custom' => 0,
            ],
            [
                'id' => 4, 'slug' => 'cpu-intel-i7-14700kf', 'type' => 'cpu',
                'name' => 'Intel Core i7-14700KF Box', 'base_price' => 6450000,
                'socket' => 'LGA1700', 'tdp' => 125, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '20 Core / 28 Thread, Up to 5.6 GHz, TDP 125W, No iGPU', 'is_custom' => 0,
            ],
            [
                'id' => 5, 'slug' => 'cpu-amd-r5-5600', 'type' => 'cpu',
                'name' => 'AMD Ryzen 5 5600 Box (with Wraith Stealth)', 'base_price' => 1750000,
                'socket' => 'AM4', 'tdp' => 65, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '6 Core / 12 Thread, 3.5 GHz - 4.4 GHz, TDP 65W, No iGPU', 'is_custom' => 0,
            ],
            [
                'id' => 6, 'slug' => 'cpu-amd-r5-5600g', 'type' => 'cpu',
                'name' => 'AMD Ryzen 5 5600G Box (with Radeon Graphics)', 'base_price' => 1900000,
                'socket' => 'AM4', 'tdp' => 65, 'has_igpu' => 1, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '6 Core / 12 Thread, 3.9 GHz - 4.4 GHz, TDP 65W, Vega 7 iGPU', 'is_custom' => 0,
            ],
            [
                'id' => 7, 'slug' => 'cpu-amd-r5-7600', 'type' => 'cpu',
                'name' => 'AMD Ryzen 5 7600 Box (with Radeon Graphics)', 'base_price' => 3250000,
                'socket' => 'AM5', 'tdp' => 65, 'has_igpu' => 1, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '6 Core / 12 Thread, 3.8 GHz - 5.1 GHz, TDP 65W, Radeon RDNA2 iGPU', 'is_custom' => 0,
            ],
            [
                'id' => 8, 'slug' => 'cpu-amd-r7-7800x3d', 'type' => 'cpu',
                'name' => 'AMD Ryzen 7 7800X3D Box', 'base_price' => 6800000,
                'socket' => 'AM5', 'tdp' => 120, 'has_igpu' => 1, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '8 Core / 16 Thread, 3D V-Cache, 4.2 GHz - 5.0 GHz, TDP 120W, Radeon iGPU', 'is_custom' => 0,
            ],

            // Motherboard (9)
            [
                'id' => 9, 'slug' => 'mobo-asrock-h610m-hdv', 'type' => 'motherboard',
                'name' => 'ASRock H610M-HDV/M.2', 'base_price' => 1100000,
                'socket' => 'LGA1700', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'mATX',
                'ram_type' => 'DDR4', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket LGA1700, mATX, 2x DDR4 Slot, PCIe 4.0, M.2 NVMe', 'is_custom' => 0,
            ],
            [
                'id' => 10, 'slug' => 'mobo-msi-pro-b760m-p-ddr4', 'type' => 'motherboard',
                'name' => 'MSI PRO B760M-P DDR4', 'base_price' => 1650000,
                'socket' => 'LGA1700', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'mATX',
                'ram_type' => 'DDR4', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket LGA1700, mATX, 4x DDR4 Slot, 2x M.2 PCIe 4.0', 'is_custom' => 0,
            ],
            [
                'id' => 11, 'slug' => 'mobo-asus-prime-b760-plus-ddr5', 'type' => 'motherboard',
                'name' => 'ASUS Prime B760-PLUS DDR5', 'base_price' => 2600000,
                'socket' => 'LGA1700', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'ATX',
                'ram_type' => 'DDR5', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket LGA1700, ATX, 4x DDR5 Slot, 3x M.2 PCIe 4.0, USB Type-C', 'is_custom' => 0,
            ],
            [
                'id' => 12, 'slug' => 'mobo-asrock-b760i-lightning-wifi', 'type' => 'motherboard',
                'name' => 'ASRock B760I Lightning WiFi Mini-ITX', 'base_price' => 2950000,
                'socket' => 'LGA1700', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'ITX',
                'ram_type' => 'DDR5', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket LGA1700, Mini-ITX, 2x DDR5 Slot, Wi-Fi 6E, Ultra Compact', 'is_custom' => 0,
            ],
            [
                'id' => 13, 'slug' => 'mobo-asrock-b450m-hdv', 'type' => 'motherboard',
                'name' => 'ASRock B450M-HDV R4.0', 'base_price' => 850000,
                'socket' => 'AM4', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'mATX',
                'ram_type' => 'DDR4', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket AM4, mATX, 2x DDR4 Slot, 1x Ultra M.2, Hemat Budget', 'is_custom' => 0,
            ],
            [
                'id' => 14, 'slug' => 'mobo-msi-b550m-pro-vdh-wifi', 'type' => 'motherboard',
                'name' => 'MSI B550M PRO-VDH WiFi', 'base_price' => 1600000,
                'socket' => 'AM4', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'mATX',
                'ram_type' => 'DDR4', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket AM4, mATX, 4x DDR4 Slot, PCIe 4.0, Wi-Fi AC onboard', 'is_custom' => 0,
            ],
            [
                'id' => 15, 'slug' => 'mobo-asrock-b650m-hdv-m2', 'type' => 'motherboard',
                'name' => 'ASRock B650M-HDV/M.2', 'base_price' => 2050000,
                'socket' => 'AM5', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'mATX',
                'ram_type' => 'DDR5', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket AM5, mATX, 2x DDR5 Slot, Blazing M.2 Gen5, VRM 8+2+1', 'is_custom' => 0,
            ],
            [
                'id' => 16, 'slug' => 'mobo-gigabyte-b650-aorus-elite-ax', 'type' => 'motherboard',
                'name' => 'Gigabyte B650 AORUS ELITE AX', 'base_price' => 3850000,
                'socket' => 'AM5', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'ATX',
                'ram_type' => 'DDR5', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket AM5, ATX, 4x DDR5 Slot, Wi-Fi 6E, PCIe 5.0 M.2, Heavy Heatsink', 'is_custom' => 0,
            ],
            [
                'id' => 17, 'slug' => 'mobo-asus-rog-strix-b650i-gaming-wifi', 'type' => 'motherboard',
                'name' => 'ASUS ROG STRIX B650E-I GAMING WIFI Mini-ITX', 'base_price' => 4950000,
                'socket' => 'AM5', 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => 'ITX',
                'ram_type' => 'DDR5', 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Socket AM5, Mini-ITX, 2x DDR5 Slot, PCIe 5.0 Ready, Wi-Fi 6E', 'is_custom' => 0,
            ],

            // RAM (4)
            [
                'id' => 18, 'slug' => 'ram-team-elite-plus-16gb-ddr4', 'type' => 'ram',
                'name' => 'Team Elite Plus Black 16GB (2x8GB) DDR4 3200MHz', 'base_price' => 520000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => 'DDR4', 'capacity_gb' => 16, 'speed_mhz' => 3200, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '16GB Kit (2x8GB), DDR4 3200MHz, CL22, Heatspreader', 'is_custom' => 0,
            ],
            [
                'id' => 19, 'slug' => 'ram-corsair-vengeance-lpx-32gb-ddr4', 'type' => 'ram',
                'name' => 'Corsair Vengeance LPX 32GB (2x16GB) DDR4 3200MHz', 'base_price' => 1120000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => 'DDR4', 'capacity_gb' => 32, 'speed_mhz' => 3200, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '32GB Kit (2x16GB), DDR4 3200MHz, Low Profile Heatsink', 'is_custom' => 0,
            ],
            [
                'id' => 20, 'slug' => 'ram-kingston-fury-beast-16gb-ddr5', 'type' => 'ram',
                'name' => 'Kingston FURY Beast 16GB (2x8GB) DDR5 5600MHz', 'base_price' => 980000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => 'DDR5', 'capacity_gb' => 16, 'speed_mhz' => 5600, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '16GB Kit (2x8GB), DDR5 5600MHz, Intel XMP 3.0 & AMD EXPO', 'is_custom' => 0,
            ],
            [
                'id' => 21, 'slug' => 'ram-corsair-vengeance-32gb-ddr5-6000', 'type' => 'ram',
                'name' => 'Corsair Vengeance 32GB (2x16GB) DDR5 6000MHz CL36', 'base_price' => 1750000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => 'DDR5', 'capacity_gb' => 32, 'speed_mhz' => 6000, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '32GB Kit (2x16GB), DDR5 6000MHz, Optimal untuk AM5 / Intel 13th-14th', 'is_custom' => 0,
            ],

            // GPU (6)
            [
                'id' => 22, 'slug' => 'gpu-none', 'type' => 'gpu',
                'name' => 'Tanpa VGA Card Tambahan (Gunakan Grafis Internal CPU)', 'base_price' => 0,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => 'Mengandalkan iGPU bawaan prosesor (Pastikan prosesor memiliki iGPU)', 'is_custom' => 0,
            ],
            [
                'id' => 23, 'slug' => 'gpu-amd-rx-6600-8gb', 'type' => 'gpu',
                'name' => 'Sapphire Pulse AMD Radeon RX 6600 8GB GDDR6', 'base_price' => 3250000,
                'socket' => null, 'tdp' => 132, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '8GB GDDR6, 128-bit, TDP 132W, Rekomendasi Gaming 1080p Hemat Daya', 'is_custom' => 0,
            ],
            [
                'id' => 24, 'slug' => 'gpu-nvidia-rtx-3050-6gb', 'type' => 'gpu',
                'name' => 'ZOTAC GAMING GeForce RTX 3050 6GB GDDR6', 'base_price' => 2650000,
                'socket' => null, 'tdp' => 70, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '6GB GDDR6, TDP 70W, Tanpa kabel power tambahan PCIe', 'is_custom' => 0,
            ],
            [
                'id' => 25, 'slug' => 'gpu-nvidia-rtx-4060-8gb', 'type' => 'gpu',
                'name' => 'Colorful GeForce RTX 4060 NB DUO 8GB GDDR6', 'base_price' => 4850000,
                'socket' => null, 'tdp' => 115, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '8GB GDDR6, TDP 115W, DLSS 3 Frame Generation, Sangat Efisien', 'is_custom' => 0,
            ],
            [
                'id' => 26, 'slug' => 'gpu-nvidia-rtx-4070-super-12gb', 'type' => 'gpu',
                'name' => 'ZOTAC GAMING GeForce RTX 4070 SUPER Twin Edge 12GB', 'base_price' => 10250000,
                'socket' => null, 'tdp' => 220, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '12GB GDDR6X, TDP 220W, Performa 1440p Ultra & Ray Tracing', 'is_custom' => 0,
            ],
            [
                'id' => 27, 'slug' => 'gpu-amd-rx-7800-xt-16gb', 'type' => 'gpu',
                'name' => 'PowerColor Hellhound Radeon RX 7800 XT 16GB', 'base_price' => 8950000,
                'socket' => null, 'tdp' => 263, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '16GB GDDR6, 256-bit, TDP 263W, VRAM Besar untuk Rendering & 1440p', 'is_custom' => 0,
            ],

            // Storage (4)
            [
                'id' => 28, 'slug' => 'storage-kioxia-exceria-g2-500gb', 'type' => 'storage',
                'name' => 'Kioxia Exceria G2 500GB NVMe M.2 SSD', 'base_price' => 540000,
                'socket' => null, 'tdp' => 5, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '500GB M.2 2280 PCIe 3.0, Read up to 2,100 MB/s with DRAM', 'is_custom' => 0,
            ],
            [
                'id' => 29, 'slug' => 'storage-adata-legend-850-1tb', 'type' => 'storage',
                'name' => 'ADATA Legend 850 LITE 1TB PCIe Gen4 x4 NVMe M.2', 'base_price' => 1050000,
                'socket' => null, 'tdp' => 6, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '1TB M.2 NVMe Gen4, Read up to 5,000 MB/s, Dilengkapi Heatsink Tipis', 'is_custom' => 0,
            ],
            [
                'id' => 30, 'slug' => 'storage-samsung-980-pro-1tb', 'type' => 'storage',
                'name' => 'Samsung 980 PRO 1TB PCIe 4.0 NVMe M.2 SSD', 'base_price' => 1650000,
                'socket' => null, 'tdp' => 7, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '1TB M.2 NVMe Gen4 Flagship, Read up to 7,000 MB/s, DRAM Cache', 'is_custom' => 0,
            ],
            [
                'id' => 31, 'slug' => 'storage-lexar-ns100-512gb-sata', 'type' => 'storage',
                'name' => 'Lexar NS100 512GB 2.5 inch SATA III SSD', 'base_price' => 430000,
                'socket' => null, 'tdp' => 4, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => null, 'specs_summary' => '512GB 2.5" SATA III, Kecepatan hingga 550 MB/s', 'is_custom' => 0,
            ],

            // PSU (5)
            [
                'id' => 32, 'slug' => 'psu-fsp-hv-pro-550w', 'type' => 'psu',
                'name' => 'FSP HV PRO 550W 80+ Bronze', 'base_price' => 630000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => 550,
                'supported_form_factors' => null, 'specs_summary' => '550 Watt, 80 Plus Bronze Certified, Flat Black Cable', 'is_custom' => 0,
            ],
            [
                'id' => 33, 'slug' => 'psu-deepcool-pk650d-650w', 'type' => 'psu',
                'name' => 'DeepCool PK650D 650W 80+ Bronze', 'base_price' => 770000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => 650,
                'supported_form_factors' => null, 'specs_summary' => '650 Watt, 80 Plus Bronze, ErP Lot 3 2014, Proteksi Lengkap OVP/SCP/OPP', 'is_custom' => 0,
            ],
            [
                'id' => 34, 'slug' => 'psu-corsair-cx750-750w', 'type' => 'psu',
                'name' => 'Corsair CX750 750W 80+ Bronze', 'base_price' => 1050000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => 750,
                'supported_form_factors' => null, 'specs_summary' => '750 Watt, 80 Plus Bronze, Single +12V Rail, Kipas 120mm Hening', 'is_custom' => 0,
            ],
            [
                'id' => 35, 'slug' => 'psu-seasonic-focus-gx750-gold', 'type' => 'psu',
                'name' => 'Seasonic FOCUS GX-750 750W 80+ Gold Fully Modular', 'base_price' => 1850000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => 750,
                'supported_form_factors' => null, 'specs_summary' => '750 Watt, 80 Plus Gold, Full Modular, Garansi Resmi 10 Tahun', 'is_custom' => 0,
            ],
            [
                'id' => 36, 'slug' => 'psu-msi-mag-a850gl-850w-pcie5', 'type' => 'psu',
                'name' => 'MSI MAG A850GL PCIE5 850W 80+ Gold ATX 3.0', 'base_price' => 1890000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => 850,
                'supported_form_factors' => null, 'specs_summary' => '850 Watt, 80 Plus Gold, Native 16-pin 12V-2x6 PCIe 5.0, Full Modular', 'is_custom' => 0,
            ],

            // Case (4)
            [
                'id' => 37, 'slug' => 'case-paradox-gaming-trinity-matx', 'type' => 'case',
                'name' => 'Paradox Gaming Trinity (mATX / Mini-ITX)', 'base_price' => 360000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => 'mATX,ITX', 'specs_summary' => 'Mendukung Motherboard mATX dan Mini-ITX, Tempered Glass samping', 'is_custom' => 0,
            ],
            [
                'id' => 38, 'slug' => 'case-cube-gaming-byron-atx', 'type' => 'case',
                'name' => 'Cube Gaming Byron Mesh Black (ATX / mATX / ITX)', 'base_price' => 450000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => 'ATX,mATX,ITX', 'specs_summary' => 'Mendukung ATX, mATX, ITX, Front Mesh High Airflow, Free 3 Fan 120mm', 'is_custom' => 0,
            ],
            [
                'id' => 39, 'slug' => 'case-montech-air-903-base-atx', 'type' => 'case',
                'name' => 'Montech AIR 903 BASE Black (E-ATX / ATX / mATX / ITX)', 'base_price' => 880000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => 'ATX,mATX,ITX', 'specs_summary' => 'Support ATX & mATX, Clearance GPU hingga 400mm, USB Type-C Depan', 'is_custom' => 0,
            ],
            [
                'id' => 40, 'slug' => 'case-jonsbo-t8-plus-itx', 'type' => 'case',
                'name' => 'Jonsbo T8 Plus Aluminium Mini-ITX Portable', 'base_price' => 990000,
                'socket' => null, 'tdp' => 0, 'has_igpu' => 0, 'form_factor' => null,
                'ram_type' => null, 'capacity_gb' => null, 'speed_mhz' => null, 'wattage' => null,
                'supported_form_factors' => 'ITX', 'specs_summary' => 'Hanya mendukung Motherboard Mini-ITX (Khusus rakitan mini kompak)', 'is_custom' => 0,
            ],
        ];
    }

    /**
     * Mengambil 3 contoh rakitan PC standar (Player Series).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getBuilds(): array
    {
        return [
            [
                'id'                   => 1,
                'build_name'           => 'PC-1 Esports & Casual 1080p',
                'builder_name'         => 'Dicky_208',
                'purpose'              => 'Gaming',
                'notes'                => 'Rakitan efisien dan hemat daya untuk game kompetitif 1080p (Valorant, CS2, Dota 2) dengan budget ramah mahasiswa.',
                'total_price'          => 7750000,
                'total_wattage'        => 240,
                'recommended_psu'      => 400,
                'compatibility_status' => '100% Kompatibel',
                'items_count'          => 7,
                'created_at'           => '2026-11-12 10:00:00',
                'updated_at'           => '2026-11-12 10:00:00',
            ],
            [
                'id'                   => 2,
                'build_name'           => 'PC-2 Sweet Spot Gaming 1440p',
                'builder_name'         => 'Devano_211',
                'purpose'              => 'Gaming',
                'notes'                => 'Kombinasi Intel Core i5-12400F, RTX 4060 DLSS 3, dan RAM 32GB untuk gaming 1440p ultra serta editing video.',
                'total_price'          => 11840000,
                'total_wattage'        => 230,
                'recommended_psu'      => 350,
                'compatibility_status' => '100% Kompatibel',
                'items_count'          => 7,
                'created_at'           => '2026-11-12 11:30:00',
                'updated_at'           => '2026-11-12 11:30:00',
            ],
            [
                'id'                   => 3,
                'build_name'           => 'PC-3 Flagship 4K & Creator Station',
                'builder_name'         => 'Himam_179',
                'purpose'              => 'Editing & 3D',
                'notes'                => 'Konfigurasi performa tinggi Ryzen 7 7800X3D + RTX 4070 SUPER + DDR5 6000MHz untuk rendering 3D & gaming 4K.',
                'total_price'          => 27030000,
                'total_wattage'        => 390,
                'recommended_psu'      => 600,
                'compatibility_status' => '100% Kompatibel',
                'items_count'          => 7,
                'created_at'           => '2026-11-12 14:15:00',
                'updated_at'           => '2026-11-12 14:15:00',
            ],
        ];
    }
}
