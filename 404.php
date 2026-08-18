<?php
declare(strict_types=1);
if (!isset($pdo)) {
    require_once __DIR__ . '/includes/db.php';
}
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'Halaman Tidak Ditemukan — BRAVO SPORT 77';
$pageDescription = 'Halaman yang kamu cari tidak ditemukan.';

require __DIR__ . '/includes/header.php';
?>
<div class="layout">
  <main>
    <div class="notfound">
      <h1>404</h1>
      <p>Halaman yang kamu cari tidak ditemukan atau sudah dipindahkan.</p>
      <a href="<?= fe_h(fe_url('/')) ?>" class="btn-home">Kembali ke Beranda</a>
    </div>
  </main>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
