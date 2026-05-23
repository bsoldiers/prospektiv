# Ide Iterasi Lanjutan untuk Prospektiv.id (Setelah MVP)

Berdasarkan status MVP saat ini (Fase 1-9 selesai), berikut adalah rekomendasi fitur dan pengembangan lebih lanjut untuk meningkatkan kualitas, keamanan, dan fungsionalitas aplikasi.

## 1. Pengujian Otomatis (Testing & CI/CD)
- **PHPUnit Tests**: Menambahkan unit test untuk Models dan Controllers utama untuk memastikan tidak ada fitur inti (seperti CRUD artikel atau Autentikasi) yang rusak pada pembaruan berikutnya.
- **Functional Tests**: Pengujian endpoint API (misalnya fitur *infinite scroll* dan unggah gambar) secara otomatis.

## 2. Peningkatan Keamanan (Security Hardening)
- **CSRF Tokens**: Implementasi token CSRF pada semua form (seperti form login, pembuatan artikel, pengaturan global) untuk mencegah serangan pemalsuan permintaan silang (Cross-Site Request Forgery).
- **Rate-Limiting**: Membatasi percobaan login yang gagal untuk mencegah *brute-force attacks*.
- **Content-Security-Policy (CSP)**: Mengonfigurasi header CSP untuk mencegah eksekusi skrip berbahaya (*Cross-Site Scripting* / XSS).
- **Secure Sessions**: Memastikan konfigurasi session cookie berjalan secara eksklusif dengan atribut `Secure` dan `HttpOnly`.

## 3. Optimasi Performa Tambahan
- **Server-Side Caching**: Menerapkan *caching* ringan (seperti menyimpan output halaman indeks/beranda dalam bentuk file HTML statis sementara, atau integrasi Redis/Memcached) untuk mengurangi beban ke database.
- **Gzip/Deflate Compression**: Menambahkan konfigurasi `.htaccess` tambahan untuk mengompresi aset statis dan teks secara otomatis, guna mempercepat waktu muat bagi pengunjung.

## 4. Sistem Interaksi & UGC (User Generated Content)
- **Sistem Komentar**: Menambahkan bagian komentar di bawah setiap artikel yang terhubung dengan akun pembaca atau menggunakan sistem pihak ketiga seperti Disqus untuk moderasi yang lebih mudah.
- **Tombol Berbagi ke Media Sosial**: Integrasi tombol *share* ke WhatsApp, Twitter/X, Facebook, dll., pada halaman `read.php`.

## 5. Fitur Skalabilitas & Manajemen Konten Ekstra
- **Sistem Tagging**: Menambahkan hierarki "Tag" selain "Kategori" agar pengelompokan artikel lebih terperinci dan fleksibel.
- **Penjadwalan Publikasi (Draft & Scheduled)**: Mengizinkan redaktur untuk menulis artikel namun menjadwalkan publikasinya di tanggal/waktu yang ditentukan di masa depan.
- **Multi-Bahasa (I18n)**: Menyediakan infrastruktur file bahasa untuk menerjemahkan tata letak website secara otomatis apabila ingin mengembangkan pasar audiens.

## 6. Pengembangan Dasbor & Analitik
- **Integrasi Web Analytics**: Menambahkan opsi untuk memasukkan ID pelacakan (seperti Google Analytics / Matomo) langsung dari menu *Global Settings*.
- **Log Aktivitas Admin**: Menyimpan jejak rekam pergerakan admin atau editor, untuk memantau siapa yang mengubah artikel mana pada waktu tertentu (Audit Trail).
