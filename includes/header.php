<?php
declare(strict_types=1);

/**
 * Shared <head> + site header/nav for every public frontend page.
 * Expects the caller to have already set:
 *   $pageTitle       (string)  — <title>, already safe or will be escaped here
 *   $pageDescription (string, optional) — meta description
 */
$pageTitle       = $pageTitle ?? 'BRAVO SPORT 77';
$pageDescription = $pageDescription ?? 'Berita olahraga terkini — Padel, Bola, dan Lifestyle.';
$currentPath     = $_SERVER['REQUEST_URI'] ?? '/';
$feHome          = fe_url('/') === '' ? '/' : fe_url('/');

/** Nav categories — placeholder brand menu approved by operator 15 Agu 2026. */
$feNavItems = [
    ['label' => 'Padel',     'slug' => 'padel'],
    ['label' => 'Bola',      'slug' => 'bola'],
    ['label' => 'Lifestyle', 'slug' => 'lifestyle'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= fe_h($pageTitle) ?></title>
<meta name="description" content="<?= fe_h($pageDescription) ?>">
<link rel="stylesheet" href="<?= fe_h(fe_url('/assets/css/frontend.css')) ?>">
</head>
<body>

<header class="site-header">
  <div class="topbar">
    <a href="<?= fe_h($feHome) ?>" class="logo">
      <span class="logo-text">BRAVO<span class="accent">SPORT 77</span></span>
      <small>Kabar Cepat, Analisis Tepat</small>
    </a>
    <form class="search-box" action="<?= fe_h(fe_url('/cari.php')) ?>" method="get">
      <input type="text" name="q" placeholder="Cari Berita">
      <button type="submit" aria-label="Cari">🔍</button>
    </form>
    <button type="button" class="hamburger-btn" aria-label="Buka menu" aria-expanded="false" aria-controls="mainnav-list">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="mainnav-wrap">
  <div class="navwrap">
    <a href="<?= fe_h($feHome) ?>" class="nav-badge"><span class="bolt">⚡</span>BS77</a>
    <nav class="mainnav">
      <ul id="mainnav-list">
        <li><a href="<?= fe_h($feHome) ?>" class="<?= ($currentPath === $feHome || $currentPath === $feHome . 'index.php') ? 'active' : '' ?>">Beranda</a></li>
        <?php foreach ($feNavItems as $item): ?>
          <li><a href="<?= fe_h(fe_category_url($item['slug'])) ?>"
                 class="<?= str_starts_with($currentPath, fe_category_url($item['slug'])) ? 'active' : '' ?>">
                <?= fe_h($item['label']) ?>
              </a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</div>

<div class="container">
