<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$config = app_config();
$pageTitle = 'Mabar VIP';
$activePage = 'mabar';
require __DIR__ . '/includes/header.php';
?>
<section class="shop-shell page-hero">
    <div class="wrap page-hero-grid">
        <div class="shop-head">
            <span class="eyebrow"><i class="pulse-dot"></i> Main bareng MASABGAR</span>
            <h1>Mabar VIP dengan <em>Top Global Yi Sun-shin.</em></h1>
            <p>Temani push rank dalam party yang lebih santai, seru, dan terarah. Paket poster menampilkan mabar 6 game, sementara detail jadwal dan harga dikonfirmasi langsung oleh admin melalui Sociabuzz.</p>
            <div class="cta-row">
                <a class="btn btn-lg" href="<?= e($config['sociabuzz_url']) ?>" target="_blank" rel="noopener">Pesan di Sociabuzz</a>
                <a class="btn btn-lg btn-ghost" href="https://wa.me/<?= e($config['admin_whatsapp']) ?>" target="_blank" rel="noopener">Tanya Admin</a>
            </div>
            <ul class="chips"><li>Pemesanan via Sociabuzz</li><li>Jadwal konfirmasi admin</li><li>Harga konfirmasi admin</li></ul>
        </div>
        <figure class="feature-poster"><img src="<?= asset($config['assets']['banner_mabar']) ?>" alt="Poster Mabar VIP MASABGAR"></figure>
    </div>
</section>
<section class="sec">
    <div class="wrap feature-grid">
        <article class="card rv"><div class="feature-number">01</div><h3>Mas Abgar sebagai partner</h3><p>Mas Abgar dikenal sebagai Top Global Yi Sun-shin dan siap menemani sesi mabar dengan komunikasi yang jelas.</p></article>
        <article class="card rv"><div class="feature-number">02</div><h3>Pesan lewat Sociabuzz</h3><p>Pemesanan Mabar VIP dilakukan langsung melalui Sociabuzz resmi MASABGAR untuk proses yang lebih mudah dan aman.</p></article>
        <article class="card rv"><div class="feature-number">03</div><h3>Atur jadwal lewat admin</h3><p>Detail waktu, slot party, dan konfirmasi harga dibicarakan langsung setelah pesanan melalui Sociabuzz.</p></article>
    </div>
</section>
<section class="wrap">
    <div class="cta">
        <div class="cta-copy">
            <h2>Siap mabar bareng Mas Abgar?</h2>
            <p>Langsung pesan sesi Mabar VIP melalui Sociabuzz. Jadwal dan detail dikonfirmasi admin.</p>
            <div class="cta-btns">
                <a class="btn btn-lime" href="<?= e($config['sociabuzz_url']) ?>" target="_blank" rel="noopener">Pesan di Sociabuzz</a>
                <a class="btn btn-dark-ghost" href="https://wa.me/<?= e($config['admin_whatsapp']) ?>" target="_blank" rel="noopener">Hubungi Admin</a>
            </div>
        </div>
        <img class="cta-art" src="<?= asset($config['assets']['mascot']) ?>" alt="Mascot MASABGAR">
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
