<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;

class CargoTraceSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================
        // 1. DATA PENGGUNA
        // =====================================

        User::updateOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'Administrator CargoTrace',
                'password' => 'Admin123!',
                'role' => 'ADMIN',
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Logistics Operator',
                'password' => 'Operator123!',
                'role' => 'OPERATOR',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer1@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'password' => 'Customer123!',
                'role' => 'CUSTOMER',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer2@gmail.com'],
            [
                'name' => 'Siti Rahma',
                'password' => 'Customer123!',
                'role' => 'CUSTOMER',
            ]
        );

        // =====================================
        // 2. DATA PERUSAHAAN KURIR
        // =====================================

        $carriers = [
            [
                'name' => 'Cargo Express Indonesia',
                'code' => 'CEI',
                'contact_email' => 'info@cargoexpress.test',
                'phone' => '021123456',
                'service_type' => 'MULTIMODAL',
                'is_active' => true,
            ],
            [
                'name' => 'Nusantara Logistics',
                'code' => 'NLG',
                'contact_email' => 'info@nusantaralogistics.test',
                'phone' => '021234567',
                'service_type' => 'SEA',
                'is_active' => true,
            ],
            [
                'name' => 'Sky Cargo Indonesia',
                'code' => 'SCI',
                'contact_email' => 'info@skycargo.test',
                'phone' => '021345678',
                'service_type' => 'AIR',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::updateOrCreate(
                ['code' => $carrier['code']],
                $carrier
            );
        }

        // =====================================
        // 3. DATA LOKASI
        // =====================================

        $locations = [
            [
                'name' => 'Pelabuhan Tanjung Priok',
                'code' => 'TJP',
                'type' => 'PORT',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'address' => 'Tanjung Priok, Jakarta Utara',
                'latitude' => -6.1040,
                'longitude' => 106.8800,
                'is_active' => true,
            ],
            [
                'name' => 'Bandara Soekarno-Hatta',
                'code' => 'CGK',
                'type' => 'AIRPORT',
                'city' => 'Tangerang',
                'country' => 'Indonesia',
                'address' => 'Bandara Soekarno-Hatta, Tangerang',
                'latitude' => -6.1256,
                'longitude' => 106.6559,
                'is_active' => true,
            ],
            [
                'name' => 'Pelabuhan Belawan',
                'code' => 'BLW',
                'type' => 'PORT',
                'city' => 'Medan',
                'country' => 'Indonesia',
                'address' => 'Belawan, Medan',
                'latitude' => 3.7860,
                'longitude' => 98.6970,
                'is_active' => true,
            ],
            [
                'name' => 'Bandara Kualanamu',
                'code' => 'KNO',
                'type' => 'AIRPORT',
                'city' => 'Deli Serdang',
                'country' => 'Indonesia',
                'address' => 'Kualanamu, Deli Serdang',
                'latitude' => 3.6422,
                'longitude' => 98.8853,
                'is_active' => true,
            ],
            [
                'name' => 'Depo Kargo Bandung',
                'code' => 'DKB',
                'type' => 'DEPOT',
                'city' => 'Bandung',
                'country' => 'Indonesia',
                'address' => 'Bandung, Jawa Barat',
                'latitude' => -6.9175,
                'longitude' => 107.6191,
                'is_active' => true,
            ],
            [
                'name' => 'Depo Kargo Surabaya',
                'code' => 'DKS',
                'type' => 'DEPOT',
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'address' => 'Surabaya, Jawa Timur',
                'latitude' => -7.2575,
                'longitude' => 112.7521,
                'is_active' => true,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['code' => $location['code']],
                $location
            );
        }

        // =====================================
        // 4. CONTOH DATA PENGIRIMAN
        // =====================================

        $customer1 = User::where('email', 'customer1@gmail.com')->first();
        $customer2 = User::where('email', 'customer2@gmail.com')->first();

        $carrier1 = Carrier::where('code', 'CEI')->first();
        $carrier2 = Carrier::where('code', 'NLG')->first();
        $carrier3 = Carrier::where('code', 'SCI')->first();

        $jakarta = Location::where('code', 'TJP')->first();
        $bandung = Location::where('code', 'DKB')->first();
        $medan = Location::where('code', 'BLW')->first();
        $surabaya = Location::where('code', 'DKS')->first();
        $jakartaAirport = Location::where('code', 'CGK')->first();
        $medanAirport = Location::where('code', 'KNO')->first();

        $samples = [
            [
                'shipment_number' => 'CT-2026-001',
                'customer_id' => $customer1->id,
                'carrier_id' => $carrier1->id,
                'origin_id' => $jakarta->id,
                'destination_id' => $bandung->id,
                'cargo_type' => 'Elektronik',
                'weight' => 150,
                'volume' => 2.50,
                'status' => 'IN_TRANSIT',
            ],
            [
                'shipment_number' => 'CT-2026-002',
                'customer_id' => $customer2->id,
                'carrier_id' => $carrier2->id,
                'origin_id' => $medan->id,
                'destination_id' => $surabaya->id,
                'cargo_type' => 'Bahan Industri',
                'weight' => 500,
                'volume' => 8.00,
                'status' => 'BOOKED',
            ],
            [
                'shipment_number' => 'CT-2026-003',
                'customer_id' => $customer1->id,
                'carrier_id' => $carrier3->id,
                'origin_id' => $jakartaAirport->id,
                'destination_id' => $medanAirport->id,
                'cargo_type' => 'Produk Farmasi',
                'weight' => 75,
                'volume' => 1.20,
                'status' => 'DELIVERED',
            ],
        ];

        foreach ($samples as $index => $shipment) {
            $shipment['expected_departure'] = now()->subDays(2 - $index);
            $shipment['expected_arrival'] = now()->addDays(2 + $index);
            $shipment['estimated_arrival'] = $index === 0
                ? now()->addDays(2)->addHours(10)
                : now()->addDays(2 + $index);

            // Sinkronisasi waktu aktual berdasarkan status shipment.
            if ($shipment['status'] === 'IN_TRANSIT') {
                $shipment['actual_departure'] = now()->subDay()->subHours(8);
                $shipment['actual_arrival'] = null;
            } elseif ($shipment['status'] === 'DELIVERED') {
                $shipment['actual_departure'] = now()->subDays(2);
                $shipment['actual_arrival'] = now()->subDay();
            } else {
                $shipment['actual_departure'] = null;
                $shipment['actual_arrival'] = null;
            }

            DB::table('shipments')->updateOrInsert(
                ['shipment_number' => $shipment['shipment_number']],
                array_merge($shipment, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        // Detail barang untuk memenuhi data model shipment_items.
        $demoItems = [
            ['CT-2026-001', 'Modul elektronik', 'ELEC-001', 4, 12.50, 'Komponen elektronik dalam kemasan pelindung.'],
            ['CT-2026-001', 'Aksesori komputer', 'COMP-002', 6, 2.25, 'Aksesori komputer untuk distribusi.'],
            ['CT-2026-002', 'Bahan baku industri', 'IND-010', 10, 50.00, 'Paket bahan baku industri.'],
            ['CT-2026-003', 'Produk farmasi', 'PHAR-100', 3, 8.00, 'Produk farmasi dengan penanganan khusus.'],
        ];
        foreach ($demoItems as [$number, $name, $sku, $quantity, $weight, $description]) {
            $shipment = \App\Models\Shipment::where('shipment_number', $number)->first();
            if ($shipment) {
                ShipmentItem::firstOrCreate(
                    ['shipment_id' => $shipment->id, 'sku' => $sku],
                    ['item_name' => $name, 'quantity' => $quantity, 'unit_weight' => $weight, 'description' => $description]
                );
            }
        }

        // Riwayat tracking demo dibuat idempotent agar seeder aman dijalankan ulang.
        $operator = User::where('email', 'operator@cargotrace.com')->first();
        $eventSamples = [
            ['CT-2026-001', 'BOOKED', now()->subDays(2), $jakarta->id, 'Shipment telah dipesan.'],
            ['CT-2026-001', 'PICKED_UP', now()->subDays(1)->subHours(8), $jakarta->id, 'Kargo telah diambil dari titik asal.'],
            ['CT-2026-001', 'IN_TRANSIT', now()->subHours(4), $bandung->id, 'Kargo sedang dalam perjalanan menuju tujuan.'],
            ['CT-2026-002', 'BOOKED', now()->subDays(1), $medan->id, 'Pemesanan shipment dikonfirmasi.'],
            ['CT-2026-003', 'BOOKED', now()->subDays(3), $jakartaAirport->id, 'Pemesanan penerbangan dikonfirmasi.'],
            ['CT-2026-003', 'PICKED_UP', now()->subDays(2), $jakartaAirport->id, 'Kargo diterima di bandara.'],
            ['CT-2026-003', 'IN_TRANSIT', now()->subDays(2)->addHours(3), $medanAirport->id, 'Kargo dalam perjalanan udara.'],
            ['CT-2026-003', 'DELIVERED', now()->subDay(), $medanAirport->id, 'Kargo berhasil diterima.'],
        ];
        foreach ($eventSamples as [$number, $status, $time, $locationId, $description]) {
            $shipment = \App\Models\Shipment::where('shipment_number', $number)->first();

            if ($shipment) {
                TrackingEvent::updateOrCreate(
                    [
                        'shipment_id' => $shipment->id,
                        'status' => $status,
                    ],
                    [
                        'event_type' => $status,
                        'event_time' => $time,
                        'location_id' => $locationId,
                        'description' => $description,
                        'created_by' => $operator?->id,
                    ]
                );
            }
        }

        $delayedShipment = \App\Models\Shipment::where('shipment_number', 'CT-2026-001')->first();
        if ($delayedShipment) {
            ShipmentException::firstOrCreate(
                ['shipment_id' => $delayedShipment->id, 'exception_type' => 'WEATHER_DELAY'],
                ['severity' => 'MEDIUM', 'status' => 'OPEN', 'detected_at' => now()->subHours(3), 'description' => 'Contoh exception keterlambatan akibat kondisi cuaca.', 'created_by' => $operator?->id]
            );
        }
    }
}
