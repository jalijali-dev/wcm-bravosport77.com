<?php declare(strict_types=1); ?>
</div><!-- /.container -->

<footer class="site-footer">
  <div class="foot-cols">
    <div class="foot-col foot-col--brand">
      <div class="foot-brand">BRAVO<span>SPORT 77</span></div>
      <p>Berita olahraga terkini seputar Padel, Bola, dan Lifestyle.</p>
      <div class="foot-social">
        <a href="#" aria-label="Facebook">FB</a>
        <a href="#" aria-label="Instagram">IG</a>
        <a href="#" aria-label="X / Twitter">X</a>
        <a href="#" aria-label="YouTube">YT</a>
      </div>
    </div>
    <div class="foot-col">
      <strong>Kanal</strong>
      <ul>
        <li><a href="<?= fe_h(fe_category_url('padel')) ?>">Padel</a></li>
        <li><a href="<?= fe_h(fe_category_url('bola')) ?>">Bola</a></li>
        <li><a href="<?= fe_h(fe_category_url('lifestyle')) ?>">Lifestyle</a></li>
      </ul>
    </div>
    <div class="foot-col">
      <strong>Tentang Kami</strong>
      <ul>
        <li><a href="#">Redaksi</a></li>
        <li><a href="#">Pedoman Media Siber</a></li>
        <li><a href="#">Kontak</a></li>
      </ul>
    </div>
  </div>
  <div class="foot-bottom">
    <strong>&copy; <?= date('Y') ?> BRAVO SPORT 77</strong> — Semua hak cipta dilindungi.
  </div>
</footer>

</body>
</html>
