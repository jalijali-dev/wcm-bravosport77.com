# HANDOFF — wcm1_version2 (checklist status per `HANDOFF-CMS-ADMIN.md`)

Sumber standar: `wcm1_version1/docs/HANDOFF-CMS-ADMIN.md`. Ini catatan
status checklist itu khusus untuk proyek `wcm1_version2`.

## 1. Isolasi Database
- [x] `config/database.php` diarahkan ke `wpm_cms_wcm1_version2` (dev
      lokal, docker `mysql`/`root`/`root`).
- [ ] Database `wpm_cms_wcm1_version2` **belum dibuat** di MySQL —
      operator perlu create manual (phpMyAdmin). Tidak ada file migration
      terpisah: begitu database kosong ada & admin panel diakses,
      `schema-guard.php` (dipanggil dari `pages.php` dkk) auto-create
      tabel `pages`, `article_categories`, `article_tags`,
      `article_tag_map`, dst saat halaman terkait pertama kali dibuka.
- [ ] Ganti ke kredensial production begitu hosting siap.

## 2. Isolasi Kredensial & Secret
- [x] `.gitignore` dibuat, meng-cover `config/database.php`,
      `config/app.php`, `config/cc-export-token.php`.
- [x] `CMS_AI_ENC_SECRET` di-generate ulang (bukan reuse wcm1_version1).
- [x] `GROWTH_AGENT_DIGEST_TOKEN` direset ke placeholder.
- [x] `.example` file untuk `database.php`/`app.php` sudah ikut ter-clone
      dari wcm1_version1 (perlu dicek isinya masih placeholder, belum
      ada value asli).

## 3. Audit Modul yang Gak Relevan
- [x] Livescore module & `sport_key` sudah otomatis bersih (clone dari
      wcm1_version1 yang sudah dibersihkan duluan) — tidak perlu ulang.
- [ ] Belum ada audit modul baru khusus untuk niche wcm1_version2 (masih
      sama niche olahraga, jadi kemungkinan besar tidak ada modul
      tambahan yang perlu dihapus — konfirmasi lagi begitu niche
      spesifik final).

## 4. Branding & Konten Netral
- [x] Tagline, login page, digest message, default created-by sudah
      diganti dari "Olahraga77.com" ke placeholder "WCM1.VERSION2".
- [x] Komentar kode internal (bukan user-facing) yang masih menyebut
      "olahraga77.com" sudah dibersihkan (`cms-admin/includes/sidebar.php`,
      `cms-admin/pages/dashboard.php`, `cms-admin/pages/pages.php`).
- [x] **Brand final ditentukan operator: "BRAVO SPORT 77"** (15 Agu 2026).
      Placeholder "WCM1.VERSION2" / badge "W1V2" sudah diganti di seluruh
      project — frontend (`includes/header.php`, `includes/footer.php`,
      `index.php`, `kategori.php`, `berita.php`, `404.php`) dan admin
      panel (`cms-admin/config/app.php` tagline, `cms-admin/login.php`,
      `cms-admin/api/growth-agent-digest.php`,
      `cms-admin/pages/prompt-control-edit.php`). Nav badge disingkat jadi
      "BS77" (butuh ruang sempit). Label "PLACEHOLDER BRAND" di bawah
      logo header dan kalimat "nama final menunggu keputusan operator"
      di footer sudah dihapus karena brand sudah final.
- [ ] Konten (artikel) — belum ada, akan digenerate terpisah nanti,
      jangan copy-paste dari tentakel lain.
- [x] **Topbar header di-redesign 15 Agu 2026** (referensi struktur
      SindoNews, bukan warna) — `includes/header.php` +
      `assets/css/frontend.css`. Topbar (baris logo+search) diganti
      background terang/putih dengan logo navy + tagline kecil "Kabar
      Cepat, Analisis Tepat" (operator dikonfirmasi lewat AskUserQuestion:
      pilih terang, bukan tetap navy gelap — biar kontras 2 lapis sama
      nav bar kategori di bawahnya yang tetap dark). Search bar jadi
      bentuk pill/rounded dengan tombol ikon kaca pembesar. Tombol "Get
      App"/"Login" (gak relevan, situs ini gak ada app/login publik)
      dihapus, diganti hamburger-button kanan (visual only, belum ada JS
      toggle — cuma tampil di layar sempit ≤860px, disembunyikan di
      desktop lewat CSS). Nav kategori (bar bawah) tetap dark navy,
      active-state diganti dari block background jadi underline amber
      (`border-bottom`) biar lebih clean. Class lama yang gak kepakai
      lagi (`.topbar-actions`, `.topbar-date`) sudah dihapus dari CSS.
      Sudah ditest render desktop & mobile (375px) di browser dev — gak
      numpuk, search bar full-width di breakpoint mobile.

## 5. Frontend Publik
- [x] **Mockup homepage disetujui operator 15 Agu 2026** — palet navy +
      amber, menu nav gaya bar solid (referensi BolaSport.com) dengan 3
      kategori: **Padel, Bola, Lifestyle**, permalink `/berita/{slug}`.
- [x] Frontend publik dari nol dibangun (reuse hanya
      `cms-admin/config/database.php`, bukan logic tampilan admin), file
      ditulis langsung ke folder `wcm1_version2/` di device operator:
      - `index.php` — homepage (headline + grid berita terbaru + sidebar
        terpopuler by views), baca dari tabel `pages` (status=published)
        + `article_categories`.
      - `kategori.php?slug=...` → routed ke `/kategori/{slug}` — list
        artikel per kategori + pagination.
      - `berita.php?slug=...` → routed ke `/berita/{slug}` — halaman
        artikel penuh, related articles, view counter (+1 tiap load,
        best-effort/non-blocking).
      - `404.php` — halaman not-found kustom.
      - `includes/db.php`, `includes/functions.php`,
        `includes/header.php`, `includes/footer.php` — shared layout &
        helper, terpisah total dari `cms-admin/includes/` (tidak reuse
        logic admin).
      - `assets/css/frontend.css` — stylesheet standalone hasil turunan
        mockup (navy `#0a1128`/`#111c3f`/`#1a2a5e`/`#22357a` + amber
        `#f2a93b`/`#f6bd63`).
      - `.htaccess` — rewrite rule `/berita/{slug}` → `berita.php`,
        `/kategori/{slug}` → `kategori.php`, custom 404.
      - `robots.txt` — disallow `/cms-admin/`, referensi `/sitemap.xml`
        (sitemap belum dibuat, lihat poin 7).
- [ ] **Belum bisa ditest end-to-end** — nunggu database
      `wpm_cms_wcm1_version2` dibuat (poin 1) dan minimal 1 artikel
      published + kategori `padel`/`bola`/`lifestyle` ada di
      `article_categories` (slug harus persis `padel`, `bola`,
      `lifestyle` biar link nav & footer match — kategori default yang
      di-seed otomatis oleh `pages.php` beda nama, cek/ubah manual di
      admin panel begitu bisa login).
- [ ] Struktur permalink & palet sudah beda dari wcm1_version1,
      wcm2_version1, Kepala secara desain — belum ada pengecekan visual
      side-by-side final (opsional, cuma double-check).

## 6. Deploy Workflow
- [ ] Git repo belum dibuat.
- [ ] `.cpanel.yml` belum dibuat (bisa adaptasi dari wcm1_version1 sekali
      repo & path production sudah jelas).

## 7. SEO Dasar
- [ ] `robots.txt` sudah ada (poin 5), tapi `sitemap.xml` & favicon
      belum dibuat — nyusul.

## 8. Verifikasi Akhir
- [ ] Belum ada yang bisa diverifikasi penuh — admin panel belum bisa
      login/publish artikel sampai database dibuat (poin 1), dan
      frontend publik belum bisa ditest end-to-end sampai ada data.

---
*Update dokumen ini setiap ada progress baru — jangan hapus history,
tandai checklist yang sudah selesai.*
