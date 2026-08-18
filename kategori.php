<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
if ($slug === '') {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$catStmt = $pdo->prepare('SELECT id, name, slug FROM article_categories WHERE slug = :slug LIMIT 1');
$catStmt->execute(['slug' => $slug]);
$category = $catStmt->fetch();

if (!$category) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$perPage = 12;
$page    = max(1, (int) ($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM pages WHERE status = 'published' AND category_id = :cid");
$countStmt->execute(['cid' => $category['id']]);
$totalRows  = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$listStmt = $pdo->prepare(
    "SELECT page_id, title, slug, excerpt, content, featured_image, published_at
     FROM pages
     WHERE status = 'published' AND category_id = :cid
     ORDER BY published_at DESC
     LIMIT :limit OFFSET :offset"
);
$listStmt->bindValue('cid', $category['id'], PDO::PARAM_INT);
$listStmt->bindValue('limit', $perPage, PDO::PARAM_INT);
$listStmt->bindValue('offset', $offset, PDO::PARAM_INT);
$listStmt->execute();
$articles = $listStmt->fetchAll();

$pageTitle       = 'Kategori ' . $category['name'] . ' — BRAVO SPORT 77';
$pageDescription = 'Kumpulan berita kategori ' . $category['name'] . '.';

require __DIR__ . '/includes/header.php';
?>

<div class="layout">
  <main>
    <div class="section-title"><span class="dot"></span>Kategori: <?= fe_h($category['name']) ?></div>

    <?php if ($articles): ?>
    <div class="grid-articles">
      <?php foreach ($articles as $article): ?>
        <div class="card">
          <div class="card-thumb"<?php if ($thumb = fe_thumb_or_placeholder($article['featured_image'])): ?> style="background-image:url('<?= fe_h($thumb) ?>');background-size:cover;background-position:center;"<?php endif; ?>>
            <span class="cat-badge"><?= fe_h($category['name']) ?></span>
          </div>
          <div class="card-body">
            <h3><a href="<?= fe_h(fe_article_url($article['slug'])) ?>"><?= fe_h($article['title']) ?></a></h3>
            <div class="card-meta"><?= fe_h(fe_date_id($article['published_at'])) ?> · <?= fe_reading_time($article['content']) ?> menit baca</div>
            <div class="permalink-hint"><?= fe_h(fe_article_url($article['slug'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
      <div class="pagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="?slug=<?= fe_h($slug) ?>&page=<?= $p ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>

    <?php else: ?>
      <p class="empty-note">Belum ada artikel published di kategori ini.</p>
    <?php endif; ?>
  </main>

  <aside>
    <div class="widget">
      <h4>Kategori Lain</h4>
      <div style="padding:14px;" class="cat-strip">
        <a href="<?= fe_h(fe_category_url('padel')) ?>">Padel</a>
        <a href="<?= fe_h(fe_category_url('bola')) ?>">Bola</a>
        <a href="<?= fe_h(fe_category_url('lifestyle')) ?>">Lifestyle</a>
      </div>
    </div>
  </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
