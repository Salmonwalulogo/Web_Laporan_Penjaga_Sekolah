# Penjaga Sekolah

Aplikasi web PHP untuk mencatat jadwal, tamu, kejadian, patroli, fasilitas, dan laporan harian. Halaman patroli tersedia di `patroli/`. APK Android membuka halaman utama `https://salmon.gamer.gd/` dan menggunakan situs yang sama.

## Menjalankan lokal

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Salin `.env.example` menjadi `.env` hanya jika belum ada, lalu isi konfigurasi database secara lokal. Jangan menimpa `.env` yang sudah ada dan jangan kirim isinya melalui chat.
3. Buka `http://localhost/WEB_PENJAGA/`.

PHP memerlukan ekstensi `mysqli`/mysqlnd dan `fileinfo`. Gunakan database yang sesuai dengan skema aplikasi lama.

## Keamanan dan data

- Jangan commit `.env`, kata sandi, database dump, APK release, atau kunci penandatanganan.
- Unggahan berada di `uploads/` dan tidak boleh dihapus saat memindahkan aplikasi.
- Login, sesi, CSRF, validasi unggahan, dan pembatasan percobaan login diterapkan pada alur PHP.
- Web dan APK memakai backend serta database yang sama. APK tidak menyimpan rahasia database.
- Sebelum mengunggah ke hosting, backup situs dan database, lalu uji login, CRUD, foto, serta laporan.

## APK Android

Buka folder `android` di Android Studio atau jalankan `gradlew.bat assembleDebug` dari folder tersebut. APK debug untuk uji tersedia di `android\app\build\outputs\apk\debug\app-debug.apk`. Distribusi publik memerlukan build release dan keystore pribadi yang disimpan aman.
