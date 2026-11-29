MASABGAR — Paket Website PHP 8.4
=================================

Isi paket
---------
Website statis-dinamis berbasis PHP 8.4, HTML5, CSS3, dan Vanilla JavaScript.
Tidak memakai Node.js, React, database, payment gateway, password akun, atau OTP.

Cara pemasangan
----------------
1. Ekstrak seluruh isi ZIP ke folder website pada hosting PHP 8.4.
2. Pastikan folder public mengarah ke folder yang berisi index.php.
3. Buka domain yang sudah terhubung ke hosting.

Halaman
-------
- index.php          Beranda, banner promosi, layanan, keunggulan, dan cara pesan.
- order-rank.php     Form Joki Rank dua tahap.
- order-gendong.php  Form Joki Gendong dua tahap.
- mabar-vip.php      Informasi Mabar VIP dan form dua tahap.
- order.php          Pengarah lama ke halaman Joki Rank.

Konfigurasi yang mudah diedit
-----------------------------
- config/settings.php berisi nomor WhatsApp admin, link Sociabuzz, aset, dan harga.
- Harga sengaja bernilai kosong/null sehingga website selalu menampilkan "Konfirmasi harga dengan admin".
- data/ranks.php berisi tier, divisi, batas bintang, dan role.
- data/heroes.php berisi daftar 133 hero lokal yang diverifikasi dari halaman hero resmi Mobile Legends dan daftar hero komunitas yang diperbarui sampai Hirara.

Catatan rank
------------
Struktur rank di formulir:
- Warrior III–I: maksimal 3 bintang per divisi.
- Elite III–I: maksimal 4 bintang per divisi.
- Master IV–I: maksimal 4 bintang per divisi.
- Grandmaster V–I, Epic V–I, Legend V–I: maksimal 5 bintang per divisi.
- Mythic: 0–24 bintang.
- Mythical Honor: 25–49 bintang.
- Mythical Glory: 50–99 bintang.
- Mythical Immortal: 100 bintang ke atas.

Ambang Mythic di atas merupakan dokumentasi komunitas Season 42 dan dapat berubah saat season atau patch baru. Periksa layar rank dalam game sebelum menjadikan angka sebagai acuan resmi.

Alur pesanan
------------
Tombol "Buat Pesanan" hanya memvalidasi dan menampilkan ringkasan di halaman yang sama. WhatsApp baru dibuka melalui tombol "Kirim Pesanan Ini ke Admin". Pesan belum dianggap terkirim sampai pelanggan menekan tombol kirim di WhatsApp.

Keamanan
--------
Form melakukan validasi sisi server PHP dan browser. Output di-escape untuk mencegah XSS. Tidak ada permintaan password maupun OTP.

Aset dan sumber
---------------
Logo, mascot, dan poster menggunakan aset asli yang disediakan pemilik proyek.
Verifikasi rank: https://timesaver.gg/blog/mobile-legends-mythic-points-system-explained
Daftar hero resmi: https://www.mobilelegends.com/hero
Sociabuzz: https://sociabuzz.com/masabgar/tribe
