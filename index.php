<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$config = app_config();
$pageTitle = 'Layanan Mobile Legends';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="wrap hero-in">
        <div>
            <span class="eyebrow rise"><i class="pulse-dot"></i> MASABGAR Mobile Legends</span>
            <h1 class="rise">Push rank lebih <em>terarah</em>, mabar lebih berkesan.</h1>
            <p class="lead rise">Layanan Joki Rank, Joki Gendong, dan Mabar VIP dengan proses pemesanan yang transparan. Isi detail, cek ringkasan, lalu kirim ke admin saat sudah siap.</p>
            <div class="cta-row rise"><a class="btn btn-lg" href="order-rank.php">Pesan Joki Rank</a><a class="btn btn-lg btn-ghost" href="#layanan">Lihat layanan</a></div>
            <ul class="chips rise"><li>Proses pemesanan transparan</li><li>Harga konfirmasi admin</li><li>Mobile-first</li></ul>
        </div>
        <div class="hero-art" data-parallax>
            <div class="blob"></div>
            <img class="hero-mascot" src="<?= asset($config['assets']['mascot']) ?>" alt="Mascot MASABGAR dengan tema Mobile Legends">
            <div class="hero-stamp"><b>TOP GLOBAL</b><span>Yi Sun-shin</span></div>
            <div class="hero-note"><strong>Pesanan jelas</strong><span>Ringkasan sebelum dikirim</span></div>
        </div>
    </div>
</section>
<section class="promo-sec" aria-label="Banner promosi">
    <div class="wrap">
        <div class="promo" data-slider>
            <div class="promo-track">
                <figure class="promo-slide is-active"><img src="<?= asset($config['assets']['banner_rank']) ?>" alt="Poster promo joki akhir season MASABGAR"></figure>
                <figure class="promo-slide"><img src="<?= asset($config['assets']['banner_mabar']) ?>" alt="Poster Mabar VIP MASABGAR"></figure>
            </div>
            <button class="promo-arrow promo-prev" type="button" data-slide-prev aria-label="Banner sebelumnya">←</button>
            <button class="promo-arrow promo-next" type="button" data-slide-next aria-label="Banner berikutnya">→</button>
            <div class="promo-dots" role="tablist" aria-label="Pilih banner"><button class="is-active" type="button" data-slide-dot="0" aria-label="Banner 1"></button><button type="button" data-slide-dot="1" aria-label="Banner 2"></button></div>
        </div>
    </div>
</section>
<section class="sec" id="layanan">
    <div class="wrap"><div class="sec-head"><span class="eyebrow">Layanan utama</span><h2>Pilih cara bermain yang paling cocok.</h2><p class="sec-lead">Setiap layanan punya alur dan kebutuhan data yang berbeda. Kamu tidak perlu memberikan password atau OTP melalui website.</p></div>
        <div class="service-grid"><article class="service-card rv"><div class="service-icon">01</div><h3>Joki Rank</h3><p>Naik dari rank saat ini menuju target yang kamu pilih, termasuk target bintang untuk tier Mythic.</p><a href="order-rank.php" class="btn btn-sm">Pesan Joki Rank</a></article><article class="service-card rv"><div class="service-icon">02</div><h3>Joki Gendong</h3><p>Main dengan akun sendiri bersama Mas Abgar. Tentukan jumlah match, role, dan hero pilihan.</p><a href="order-gendong.php" class="btn btn-sm">Pesan Joki Gendong</a></article><article class="service-card rv"><div class="service-icon">03</div><h3>Mabar VIP</h3><p>Party bersama Mas Abgar untuk sesi mabar yang lebih seru. Jadwal dan harga dikonfirmasi admin.</p><a href="mabar-vip.php" class="btn btn-sm">Lihat Mabar VIP</a></article></div>
    </div>
</section>
<section class="sec sec-tint" id="keunggulan"><div class="wrap"><div class="sec-head"><span class="eyebrow">Kenapa MASABGAR</span><h2>Rapi di awal, jelas sampai akhir.</h2></div><div class="feature-grid"><article class="card rv"><div class="feature-number">01</div><h3>Ringkasan sebelum kirim</h3><p>Pesanan tidak langsung membuka WhatsApp. Semua detail tampil lebih dulu agar mudah diperiksa.</p></article><article class="card rv"><div class="feature-number">02</div><h3>Data yang relevan saja</h3><p>Form hanya meminta data layanan yang diperlukan. Tidak ada kolom password maupun OTP.</p></article><article class="card rv"><div class="feature-number">03</div><h3>Mobile-first</h3><p>Navbar, pilihan rank, hero, dan tombol dibuat nyaman digunakan dari layar HP.</p></article></div></div></section>
<section class="sec" id="cara-pesan"><div class="wrap"><div class="sec-head"><span class="eyebrow">Cara pemesanan</span><h2>Tiga langkah tanpa kejutan.</h2></div><div class="steps"><article class="step-card rv"><b>01</b><h3>Isi detail</h3><p>Pilih rank, target, role, hero, atau jumlah match sesuai layanan.</p></article><article class="step-card rv"><b>02</b><h3>Buat pesanan</h3><p>Periksa ringkasan yang muncul tepat di bawah form.</p></article><article class="step-card rv"><b>03</b><h3>Kirim ke admin</h3><p>WhatsApp terbuka dengan pesan yang sudah dirapikan. Kamu tetap menekan tombol kirim sendiri.</p></article></div></div></section>
<section class="sec about-sec" id="tentang"><div class="wrap about-grid"><img src="<?= asset($config['assets']['logo']) ?>" alt="Mascot MASABGAR" class="about-logo"><div><span class="eyebrow">Tentang MASABGAR</span><h2>Teman push rank yang paham permainan.</h2><p>MASABGAR hadir untuk membuat layanan Mobile Legends terasa lebih sederhana, terarah, dan nyaman. Mas Abgar dikenal sebagai Top Global Yi Sun-shin, dengan pilihan layanan yang bisa disesuaikan dengan kebutuhan pemain.</p><a class="btn btn-lg" href="order-rank.php">Mulai dari Joki Rank</a></div></div></section>
<section class="wrap"><div class="cta"><div class="cta-copy"><h2>Siap susun target rank kamu?</h2><p>Isi form tanpa password dan lihat detail pesanan sebelum mengirimnya ke admin.</p><div class="cta-btns"><a class="btn btn-lime" href="order-rank.php">Buat pesanan</a><a class="btn btn-dark-ghost" href="mabar-vip.php">Mabar VIP</a></div></div><img class="cta-art" src="<?= asset($config['assets']['mascot']) ?>" alt="Mascot MASABGAR"></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
