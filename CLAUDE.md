# Project: WCM 1 - Version 2 — "kaki baru" langsung dari WPM 1 (paralel dengan wcm1_version1)

> **WAJIB DIBACA DI AWAL SESI, SEBELUM AKSI APAPUN.** Setelah baca file
> ini, baca juga `docs/HANDOFF.md` (checklist detail) dan `docs/ROADMAP.md`
> (status per fase) sebelum mulai kerja. Standar umum clone/handoff admin
> panel: `wcm1_version1/docs/HANDOFF-CMS-ADMIN.md` (dipakai lintas
> proyek). Kalau ada keputusan besar yang masih kosong di bawah (domain,
> nama brand final, permalink), TANYA operator dulu — jangan asumsi
> sendiri.

## Konteks & tujuan

Situs ini adalah cabang baru **langsung dari WPM 1** (`wpm_sagagoal.com`,
Kepala/money site) — BUKAN backlink lewat `wcm1_version1`. Dalam diagram
struktur tentakel operator (15 Agu 2026), ini "WCM 1 V.2": paralel dengan
`wcm1_version1` (yang jadi "WCM 1 V.1"), sama-sama dapat backlink
langsung dari Kepala, dan masing-masing rencananya bercabang lagi ke
Tentakel 2/3 sendiri-sendiri nantinya.

**Niche:** website olahraga juga (sama kayak wcm1_version1), karena
sumbernya sama dari Kepala WPM — niche/kategori spesifik & brand final
masih perlu dikonfirmasi operator (lihat "Yang BELUM dikerjakan").

## Risiko penting yang harus diingat (jangan skip)

1. **Database HARUS terpisah** — dari wcm1_version1, wcm2_version1,
   maupun dari Kepala. `cms-admin/config/database.php` sudah diarahkan ke
   `wpm_cms_wcm1_version2` (dev lokal docker `mysql`/`root`/`root`), TAPI
   **database ini BELUM dibuat** di MySQL — operator perlu create
   database kosong dulu (via phpMyAdmin) sebelum admin panel bisa jalan
   penuh, sama seperti proses wcm2_version1.
2. **Hindari duplicate content & PBN footprint** — konten harus
   digenerate/ditulis terpisah dari wcm1_version1/wcm2_version1/Kepala
   (bukan copy-paste), tema visual frontend harus beda secara visual dari
   ketiganya, dan struktur permalink sebaiknya juga dibikin beda.
3. **cms-admin di-clone dari `wcm1_version1`** (nearest tentakel yang
   sudah bersih dari livescore/sport_key, sesuai standar
   HANDOFF-CMS-ADMIN §"clone dari tentakel terdekat, bukan dari money
   site langsung") — jadi otomatis ikut bersih, tidak perlu bongkar ulang
   modul livescore.

## Yang SUDAH dikerjakan

**15 Agu 2026:**
- Folder `wcm1_version2` dibuat, `cms-admin/` di-clone dari
  `wcm1_version1/cms-admin/`.
- Isolasi kredensial: `DB_NAME` diganti `wpm_cms_wcm1_version2`,
  `CMS_AI_ENC_SECRET` di-generate ulang (bukan reuse wcm1_version1),
  `GROWTH_AGENT_DIGEST_TOKEN` direset ke placeholder
  `GANTI_DENGAN_TOKEN_ACAK_ASLI`.
- Branding dibersihkan dari sisa "Olahraga77.com": tagline
  (`config/app.php` → `WCM1.VERSION2`, placeholder), `login.php`, pesan
  digest di `api/growth-agent-digest.php`, default created-by di
  `pages/prompt-control-edit.php`. (Komentar internal di
  `includes/sidebar.php`, `pages/dashboard.php`, `pages/pages.php` yang
  masih menyebut "olahraga77.com" sengaja dibiarkan — cuma komentar kode,
  gak muncul ke user/AI, aman dibersihkan belakangan kalau mau rapi.)
- `.gitignore` dibuat (pola sama dengan wcm1_version1, ditambah
  `cc-export-token.php` biar konsisten kalau nanti modul Command Center
  ditambahkan ke sini juga).
- **Belum:** database `wpm_cms_wcm1_version2` di MySQL (operator perlu
  create manual dulu), Git repo, hosting/domain, frontend publik.

## Yang BELUM dikerjakan — task list buat lanjut

1. **Operator create database MySQL kosong `wpm_cms_wcm1_version2`** di
   dev lokal (via phpMyAdmin), lalu jalankan schema migration (cek
   `migration/` di wcm1_version1 atau wpm_sagagoal.com kalau ada script
   siap pakai, atau cek `schema-guard.php` mana yang auto-create).
2. Domain & brand final belum ditentukan — operator sebut "olahraga
   juga karena satu sumber dari Kepala WPM", tapi nama brand/niche
   spesifik (kayak "Biang Olahraga" punya wcm2_version1) belum final.
3. Struktur permalink, palet warna, dan layout frontend publik — HARUS
   beda dari wcm1_version1, wcm2_version1, dan Kepala (lihat poin risiko
   #2 di atas). Belum ada mockup yang disetujui operator.
4. Setelah brand & desain fix: bangun frontend publik dari nol (index,
   artikel, kategori, dst — reuse cuma `config/database.php`, bukan
   logic tampilan), robots.txt/sitemap/favicon, Git repo terpisah +
   `.cpanel.yml`.
5. Begitu domain/hosting production siap, `cms-admin/config/database.php`
   wajib diganti ke kredensial production yang genuinely terpisah.

## Cara lanjut sesi ini

Baca file ini dulu di awal sesi, lalu `docs/HANDOFF.md` buat checklist
detail dan `docs/ROADMAP.md` buat status per fase. Kalau ada keputusan
besar yang belum jelas (brand, domain, desain), TANYA operator dulu —
jangan asumsi sendiri, ini project SEO/backlink yang sensitif soal
footprint & duplicate content.
