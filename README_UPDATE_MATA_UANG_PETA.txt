CARGOTRACE - PEMBARUAN MATA UANG & PETA

Isi ZIP ini hanya file yang diperbarui. Ekstrak/merge isi ZIP ke folder proyek D:\CargoTrace dan izinkan file dengan nama sama ditimpa.

Perubahan:
1. Pengaturan sistem menerima IDR, USD, EUR, SGD, MYR, JPY, GBP, dan AUD.
2. Mata uang pilihan sistem dipakai untuk tampilan harga pada daftar/detail pengiriman, laporan, dan log aktivitas.
3. Nilai harga dikonversi dari mata uang asal transaksi ke mata uang pilihan sistem menggunakan kurs terbaru dari Open ER API. Kurs disimpan dalam cache selama 6 jam.
4. Form tambah pengiriman menggunakan mata uang sistem sebagai pilihan awal.
5. Peta Dashboard dan detail pengiriman memiliki pilihan layer Peta Jalan / Satelit (Esri World Imagery).
6. Marker peta memakai ikon kendaraan truk atau pesawat. Ikon pesawat dipilih jika nama carrier/jenis kargo mengandung kata yang mengindikasikan angkutan udara; selain itu menggunakan truk.

Catatan:
- Konversi kurs membutuhkan koneksi internet. Jika API kurs tidak dapat diakses, sistem mempertahankan nilai dan kode mata uang asal agar tidak menampilkan nominal hasil konversi yang keliru.
- Ikon truk/pesawat adalah penanda visual berdasarkan teks carrier/jenis kargo, bukan bukti posisi GPS kendaraan/pesawat secara langsung.
- Peta satelit memerlukan koneksi internet dan layanan tile Esri.
- Tidak ada file .env atau database yang disertakan/diubah.

Setelah menyalin file, jalankan di PowerShell:
cd D:\CargoTrace
& "D:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe" artisan optimize:clear

Lalu refresh browser dengan Ctrl + F5.
