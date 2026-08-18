<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

/**
 * Homepage — 1 headline (terbaru/featured) + grid berita terbaru + sidebar
 * terpopuler (by views). Only reads from `pages` (status = published);
 * never writes.
 */

// Headline: prefer is_featured, fall back to most recent published.
$headlineStmt = $pdo->prepare(
    "SELECT p.page_id, p.title, p.slug, p.excerpt, p.content, p.featured_image,
            p.published_at, c.name AS category_name, c.slug AS category_slug
     FROM pages p
     LEFT JOIN article_categories c ON c.id = p.category_id
     WHERE p.status = 'published'
     ORDER BY p.is_featured DESC, p.published_at DESC
     LIMIT 1"
);
$headlineStmt->execute();
$headline = $headlineStmt->fetch();

// Berita terkait — next few most recent published articles, shown beside the hero.
$relatedStmt = $pdo->prepare(
    "SELECT p.page_id, p.title, p.slug, p.published_at, c.name AS category_name
     FROM pages p
     LEFT JOIN article_categories c ON c.id = p.category_id
     WHERE p.status = 'published' AND p.page_id != :headline_id
     ORDER BY p.published_at DESC
     LIMIT 4"
);
$relatedStmt->execute(['headline_id' => $headline['page_id'] ?? 0]);
$heroRelated = $relatedStmt->fetchAll();
$heroRelatedIds = array_column($heroRelated, 'page_id');

// Latest articles grid (excluding headline + hero-related).
$excludeIds = array_merge([$headline['page_id'] ?? 0], $heroRelatedIds);
$excludePlaceholders = implode(',', array_fill(0, count($excludeIds), '?'));
$latestStmt = $pdo->prepare(
    "SELECT p.page_id, p.title, p.slug, p.excerpt, p.content, p.featured_image,
            p.published_at, c.name AS category_name, c.slug AS category_slug
     FROM pages p
     LEFT JOIN article_categories c ON c.id = p.category_id
     WHERE p.status = 'published' AND p.page_id NOT IN ($excludePlaceholders)
     ORDER BY p.published_at DESC
     LIMIT 8"
);
$latestStmt->execute($excludeIds);
$latestArticles = $latestStmt->fetchAll();

// Terpopuler — most-viewed published articles (row w/ thumbnail).
$popularStmt = $pdo->query(
    "SELECT p.page_id, p.title, p.slug, p.views, p.featured_image, c.name AS category_name
     FROM pages p
     LEFT JOIN article_categories c ON c.id = p.category_id
     WHERE p.status = 'published'
     ORDER BY p.views DESC, p.published_at DESC
     LIMIT 5"
);
$popularArticles = $popularStmt ? $popularStmt->fetchAll() : [];

// Topik terpopuler — category chips (only 3 categories exist so far).
$topicChips = [
    ['label' => 'Padel',     'slug' => 'padel'],
    ['label' => 'Bola',      'slug' => 'bola'],
    ['label' => 'Lifestyle', 'slug' => 'lifestyle'],
];

$pageTitle       = 'BRAVO SPORT 77 — Berita Padel, Bola & Lifestyle';
$pageDescription = 'Berita olahraga terkini seputar Padel, Bola, dan Lifestyle.';

require __DIR__ . '/includes/header.php';
?>

<div class="hero-block">
  <?php if ($headline): ?>
  <div class="hero">
    <?php if ($headline['category_name']): ?>
      <div class="hero-tag"><?= fe_h($headline['category_name']) ?></div>
    <?php endif; ?>
    <div class="hero-content">
      <?php if ($headline['category_name']): ?>
        <div class="cat"><?= fe_h($headline['category_name']) ?></div>
      <?php endif; ?>
      <h1><a href="<?= fe_h(fe_article_url($headline['slug'])) ?>"><?= fe_h($headline['title']) ?></a></h1>
      <p><?= fe_h(fe_excerpt($headline['excerpt'] !== '' ? $headline['excerpt'] : $headline['content'], 160)) ?></p>
      <div class="hero-meta"><?= fe_h(fe_date_id($headline['published_at'])) ?> · <?= fe_reading_time($headline['content']) ?> menit baca</div>
    </div>
  </div>
  <?php else: ?>
  <div class="hero hero-empty">
    <div class="hero-content">
      <h1>Belum ada artikel published</h1>
      <p>Konten akan tampil di sini begitu artikel pertama dipublish lewat admin panel.</p>
    </div>
  </div>
  <?php endif; ?>

  <div class="hero-related">
    <h4>Berita Terkait</h4>
    <?php if ($heroRelated): ?>
    <ul>
      <?php foreach ($heroRelated as $article): ?>
        <li>
          <?php if ($article['category_name']): ?><span class="cat"><?= fe_h($article['category_name']) ?></span><?php endif; ?>
          <a href="<?= fe_h(fe_article_url($article['slug'])) ?>"><?= fe_h($article['title']) ?></a>
          <span class="meta"><?= fe_h(fe_date_id($article['published_at'])) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
      <div class="widget-empty">Belum ada berita terkait.</div>
    <?php endif; ?>
  </div>
</div>

<div class="ad-slot ad-slot--wide">Ad Slot 970×90<br>(placeholder)</div>

<div class="layout">
  <main>

    <div class="section-title"><span class="dot"></span>Kategori</div>
    <div class="cat-strip">
      <a href="<?= fe_h(fe_category_url('padel')) ?>">Padel</a>
      <a href="<?= fe_h(fe_category_url('bola')) ?>">Bola</a>
      <a href="<?= fe_h(fe_category_url('lifestyle')) ?>">Lifestyle</a>
    </div>

    <div class="section-title"><span class="dot"></span>Berita Terkini</div>
    <?php if ($latestArticles): ?>
    <div class="grid-articles grid-articles--4col">
      <?php foreach ($latestArticles as $article): ?>
        <div class="card">
          <div class="card-thumb"<?php if ($thumb = fe_thumb_or_placeholder($article['featured_image'])): ?> style="background-image:url('<?= fe_h($thumb) ?>');background-size:cover;background-position:center;"<?php endif; ?>>
            <?php if ($article['category_name']): ?>
              <span class="cat-badge"><?= fe_h($article['category_name']) ?></span>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <h3><a href="<?= fe_h(fe_article_url($article['slug'])) ?>"><?= fe_h($article['title']) ?></a></h3>
            <div class="card-meta"><?= fe_h(fe_date_id($article['published_at'])) ?> · <?= fe_reading_time($article['content']) ?> menit baca</div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="empty-note">Belum ada artikel lain yang published.</p>
    <?php endif; ?>

    <div class="section-title"><span class="dot"></span>Terpopuler</div>
    <?php if ($popularArticles): ?>
    <div class="popular-row">
      <?php foreach ($popularArticles as $i => $article): ?>
        <a class="popular-item" href="<?= fe_h(fe_article_url($article['slug'])) ?>">
          <span class="popular-num"><?= $i + 1 ?></span>
          <div class="popular-thumb"<?php if ($thumb = fe_thumb_or_placeholder($article['featured_image'])): ?> style="background-image:url('<?= fe_h($thumb) ?>');background-size:cover;background-position:center;"<?php endif; ?>></div>
          <div class="popular-body">
            <?php if ($article['category_name']): ?><span class="cat"><?= fe_h($article['category_name']) ?></span><?php endif; ?>
            <span class="title"><?= fe_h($article['title']) ?></span>
            <span class="views"><?= number_format((int) $article['views'], 0, ',', '.') ?> views</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="empty-note">Belum ada data.</p>
    <?php endif; ?>

    <div class="section-title"><span class="dot"></span>Topik Terpopuler</div>
    <div class="topic-chips">
      <?php foreach ($topicChips as $chip): ?>
        <a href="<?= fe_h(fe_category_url($chip['slug'])) ?>">#<?= fe_h($chip['label']) ?></a>
      <?php endforeach; ?>
    </div>

  </main>

  <aside>
    <div class="widget">
      <h4>Iklan</h4>
      <div style="padding:14px;">
        <div class="ad-slot">Ad Slot 300×250<br>(placeholder)</div>
      </div>
    </div>
  </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
