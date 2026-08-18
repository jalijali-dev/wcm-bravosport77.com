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

$stmt = $pdo->prepare(
    "SELECT p.page_id, p.title, p.slug, p.excerpt, p.content, p.featured_image,
            p.meta_title, p.meta_description, p.canonical_url, p.published_at, p.views,
            c.name AS category_name, c.slug AS category_slug,
            a.name AS author_name
     FROM pages p
     LEFT JOIN article_categories c ON c.id = p.category_id
     LEFT JOIN admins a ON a.admin_id = p.author_id
     WHERE p.slug = :slug AND p.status = 'published'
     LIMIT 1"
);
$stmt->execute(['slug' => $slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Best-effort view counter — never blocks rendering if it fails.
try {
    $pdo->prepare('UPDATE pages SET views = views + 1 WHERE page_id = :id')
        ->execute(['id' => $article['page_id']]);
} catch (Throwable $e) {
    // ignore — view count is not critical
}

$relatedStmt = $pdo->prepare(
    "SELECT title, slug, published_at
     FROM pages
     WHERE status = 'published' AND category_id = (SELECT category_id FROM pages WHERE page_id = :id_for_category)
       AND page_id != :id_exclude
     ORDER BY published_at DESC
     LIMIT 4"
);
$relatedStmt->execute([
    'id_for_category' => $article['page_id'],
    'id_exclude'      => $article['page_id'],
]);
$related = $relatedStmt->fetchAll();

$pageTitle       = ($article['meta_title'] !== '' ? $article['meta_title'] : $article['title']) . ' — BRAVO SPORT 77';
$pageDescription = $article['meta_description'] !== '' ? $article['meta_description'] : fe_excerpt($article['content'], 160);

require __DIR__ . '/includes/header.php';
?>

<div class="layout">
  <main>
    <article class="article-full">
      <?php if ($article['category_name']): ?>
        <a href="<?= fe_h(fe_category_url($article['category_slug'])) ?>" class="article-cat"><?= fe_h($article['category_name']) ?></a>
      <?php endif; ?>
      <h1><?= fe_h($article['title']) ?></h1>
      <div class="article-meta">
        <?= fe_h($article['author_name'] ?: 'Redaksi') ?> · <?= fe_h(fe_date_id($article['published_at'])) ?> ·
        <?= fe_reading_time($article['content']) ?> menit baca · <?= (int) $article['views'] ?> views
      </div>
      <?php if ($thumb = fe_thumb_or_placeholder($article['featured_image'])): ?>
        <div class="article-thumb" style="background-image:url('<?= fe_h($thumb) ?>');"></div>
      <?php endif; ?>
      <div class="article-body">
        <?= $article['content'] /* trusted admin-authored HTML from CMS */ ?>
      </div>
      <div class="article-permalink">Permalink: <?= fe_h(fe_article_url($article['slug'])) ?></div>
    </article>

    <?php if ($related): ?>
    <div class="section-title"><span class="dot"></span>Berita Terkait</div>
    <div class="grid-articles">
      <?php foreach ($related as $r): ?>
        <div class="card">
          <div class="card-thumb"></div>
          <div class="card-body">
            <h3><a href="<?= fe_h(fe_article_url($r['slug'])) ?>"><?= fe_h($r['title']) ?></a></h3>
            <div class="card-meta"><?= fe_h(fe_date_id($r['published_at'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </main>

  <aside>
    <div class="widget">
      <h4>Kategori</h4>
      <div style="padding:14px;" class="cat-strip">
        <a href="<?= fe_h(fe_category_url('padel')) ?>">Padel</a>
        <a href="<?= fe_h(fe_category_url('bola')) ?>">Bola</a>
        <a href="<?= fe_h(fe_category_url('lifestyle')) ?>">Lifestyle</a>
      </div>
    </div>
    <div class="widget">
      <h4>Iklan</h4>
      <div style="padding:14px;">
        <div class="ad-slot">Ad Slot 300×250<br>(placeholder)</div>
      </div>
    </div>
  </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
