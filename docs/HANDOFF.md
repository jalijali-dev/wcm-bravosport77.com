# HANDOFF — wcm1_version2 (checklist status per `HANDOFF-CMS-ADMIN.md`)

Sumber standar: `wcm1_version1/docs/HANDOFF-CMS-ADMIN.md`. Ini catatan
status checklist itu khusus untuk proyek `wcm1_version2`.

## 1. Isolasi Database
- [x] `config/database.php` diarahkan ke `wpm_cms_wcm1_version2` (dev
      lokal, docker `mysql`/`root`/`root`).
- [ ] Database `wpm_cms_wcm1_version2` **belum dibuat** di MySQL —
      operator perlu create manual (phpMyAdmin), lalu jalankan schema
      migration.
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
- [ ] Komentar kode internal (bukan user-facing) di beberapa file masih
      menyebut "olahraga77.com" — harmless, tapi bisa dibersihkan nanti
      (`includes/sidebar.php`, `pages/dashboard.php`, `pages/pages.php`).
- [ ] Ganti placeholder "WCM1.VERSION2" ke nama brand final begitu
      ditentukan.
- [ ] Konten (artikel) — belum ada, akan digenerate terpisah nanti,
      jangan copy-paste dari tentakel lain.

## 5. Frontend Publik
- [ ] Belum dibangun sama sekali. Butuh: struktur permalink, palet
      warna, layout — semua harus beda dari wcm1_version1, wcm2_version1,
      dan Kepala. Perlu mockup yang disetujui operator dulu sebelum
      ngoding (sama seperti proses wcm2_version1).

## 6. Deploy Workflow
- [x] `.gitignore` dilengkapi (ternyata belum ada di disk meski catatan
      sebelumnya bilang sudah — dibuat ulang 18 Agu 2026, exclude
      `database.php`/`app.php`/`cc-export-token.php` supaya secret asli
      gak ke-commit). `.example` file untuk `database.php`/`app.php`
      dibuat juga (secret di-strip jadi `CHANGE_ME`).
- [x] Git repo dibuat & di-push ke
      `github.com/jalijali-dev/wcm-bravosport77.com` (branch `main`,
      commit awal, working tree bersih, tracking `origin/main`).
      18 Agu 2026.
- [x] `.cpanel.yml` dibuat, diadaptasi dari `wcm1_version1` (rsync +
      exclude `database.php`/`app.php`/`uploads` + fix permission
      755/644). **Masih placeholder** `DEPLOYPATH=/home/USERNAME/public_html/`
      — perlu diganti ke path docroot production asli `bravosport77.com`
      sebelum "Deploy HEAD Commit" pertama di cPanel.
- [ ] Domain `bravosport77.com` — brand sudah fix (dipakai juga sebagai
      `CMS_ADMIN_TAGLINE` di `config/app.php`), tapi docroot/hosting
      production path belum dikonfirmasi ke sesi ini.
- [ ] Database production: operator konfirmasi hosting/kredensial MySQL
      sudah siap, tapi belum ditempel ke `database.php` di server (file
      ini gitignored, isi manual di server — lihat poin 1 di bawah).

## 7. SEO Dasar
- [ ] robots.txt, sitemap.xml, favicon — belum dibuat, nyusul setelah
      frontend publik jadi.

## 8. Verifikasi Akhir
- [ ] Belum ada yang bisa diverifikasi (admin panel belum bisa login
      penuh sampai database dibuat).

---
*Update dokumen ini setiap ada progress baru — jangan hapus history,
tandai checklist yang sudah selesai.*