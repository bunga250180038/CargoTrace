# Checklist UAS CargoTrace (mengacu pada project brief)

| Area | Isi yang harus didemonstrasikan | Status dalam arsip |
|---|---|---|
| Roles | Admin, operator, customer | Role dan middleware tersedia; uji akses tiap role tetap wajib dilakukan |
| Shipment lifecycle | CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED | `TrackingService` memvalidasi transisi; halaman CRUD shipment tersedia |
| Tracking | Event historis, waktu, lokasi, koordinat, deskripsi | Model, migration, controller, timeline tersedia |
| ETA/delay | Bandingkan estimated vs expected arrival; LOW/MEDIUM/HIGH | `EtaService`, kolom `estimated_arrival`, serta ambang alert `delay_threshold_hours` dari konfigurasi sistem tersedia |
| Exceptions | Enam tipe, severity, OPEN/INVESTIGATING/RESOLVED | Model, migration, controller, API tersedia |
| Map | Leaflet + OpenStreetMap | Peta sudah ada di dashboard; verifikasi marker dan atribusi saat demo |
| External API | Weather/geocoding | Weather Open-Meteo tersedia; geocoding tambahan tidak wajib karena brief meminta minimal satu |
| Dashboard | Total/status/delayed/exceptions/charts | Dashboard asli dipertahankan; cek data langsung setelah seeding |
| Search/filter/pagination | Search dan filter operasional | Search/status/pagination pada daftar shipment; uji filter tambahan sesuai skenario |
| Notification | In-app | Notifikasi pribadi untuk setiap role, halaman ringkasan admin, dan API tracking/exception yang membuat notifikasi tersedia |
| Audit | Aktor, aksi, waktu, entity | Model dan menu audit log tersedia |
| Database | ERD, relasi, FK, index, shipment items | Migration, model `ShipmentItem`, relasi, dan `docs/ERD.md` tersedia; tim wajib menjelaskan cardinality |
| REST API | Auth, CRUD, tracking, carriers, locations, exceptions | Routes dan controller API Sanctum ditambahkan; Postman collection tersedia |
| Security | Hash, auth, authorization, validation, .env | Hashing dan middleware tersedia; API menerapkan ownership/role checks; lakukan review manual seluruh route web |
| Testing | Auth, CRUD, invalid transition, ETA, API authorization | Test ETA dan API auth disediakan; tambahkan skenario CRUD/role/status dari kelompok sebelum submit |
| Documentation | English README, ERD, architecture, Postman | Disediakan |
| Deployment | Live URL, demo account | Harus dilakukan oleh tim; tidak dapat dibuat hanya dari ZIP |
| Evidence | Test screenshots, demo video, GitHub commit history | Harus direkam/dibuat dari komputer dan akun kelompok |

## Skenario demo yang disarankan

1. Login sebagai admin, tunjukkan dashboard, carrier, lokasi, pengguna, konfigurasi, notifikasi, dan audit log.
2. Login sebagai operator, buat shipment baru.
3. Tambahkan tracking event berurutan dan tunjukkan timeline serta peta.
4. Coba transisi status yang salah untuk membuktikan validasi backend.
5. Atur estimated arrival lebih lambat dari expected arrival, lalu tampilkan analisis ETA.
6. Buat exception `WEATHER_DELAY`, ubah status menjadi `INVESTIGATING`, lalu `RESOLVED`.
7. Login sebagai customer dan pastikan hanya shipment miliknya yang terlihat.
8. Jalankan request API dari Postman dan tunjukkan response JSON serta status code.
9. Tunjukkan automated test dengan `php artisan test`.

## Hal yang wajib disesuaikan kelompok

- Ganti demo data dengan carrier, rute, exception utama, dan skenario unik kelompok.
- Konfirmasi threshold keterlambatan khusus kelompok kepada dosen. Severity contoh 6/24 jam tetap menjadi rule bawaan; ubah `delay_threshold_hours` di menu Konfigurasi Sistem mengikuti parameter kelompok untuk ambang alert kelompok.
- Buat screenshot pengujian aktual, rekam demo singkat, push ke repository publik, dan deploy aplikasi.
- Catat sumber template/library/kode eksternal dan pahami setiap file sebelum interview.
