# APK Penjaga Sekolah

Aplikasi Android WebView ini membuka halaman utama di `https://salmon.gamer.gd/`. Pengguna masuk dari halaman utama, lalu memilih modul patroli dari menu aplikasi. Cookie sesi disimpan WebView agar navigasi ke modul lain tetap login.

Navigasi di dalam aplikasi dibatasi ke host tersebut dan hanya melalui HTTPS; tautan HTTP/HTTPS ke host lain dibuka di browser. Aplikasi menolak sertifikat TLS yang tidak valid dan menampilkan pesan dengan tombol coba lagi saat situs tidak dapat dijangkau. APK hanya dapat bekerja setelah domain dan HTTPS server aktif.

## Membangun APK debug

1. Buka folder `android` di Android Studio, atau jalankan `gradlew.bat assembleDebug` dari folder tersebut.
2. APK debug dibuat di `app\build\outputs\apk\debug\app-debug.apk`.

APK debug dapat dipasang untuk pengujian. Distribusi publik memerlukan APK/AAB release yang ditandatangani dengan kunci milik pemilik aplikasi.

Situs harus memiliki sertifikat HTTPS yang valid dan dapat diakses dari perangkat Android. APK tidak mengizinkan koneksi HTTP atau mengabaikan kesalahan sertifikat.
