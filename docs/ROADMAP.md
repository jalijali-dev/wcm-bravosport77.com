# Progress Roadmap — WCM 1 - Version 2

Status per 15 Agustus 2026.

Legenda: 🟢 Selesai · 🟠 Sebagian · ⚪ Belum mulai

> **Update 15 Agu 2026 (rename brand selesai):** Nama brand final sudah
> ditentukan operator: **BRAVO SPORT 77** (ganti dari placeholder
> `WCM1.VERSION2` / badge nav `W1V2`). Task rename ke seluruh frontend +
> admin panel **sudah selesai dan divalidasi render di browser** —
> homepage, halaman kategori/artikel/404, dan halaman login admin semua
> sudah nampilin "BRAVO SPORT 77" (badge nav disingkat "BS77"). Label
> "PLACEHOLDER BRAND" di header dan kalimat "nama final menunggu
> keputusan operator" di footer sudah dihapus. Komentar kode internal
> yang masih nyebut "olahraga77.com" juga sudah dibersihkan.
>
> Niche: olahraga, kaki baru langsung dari Kepala (WPM), paralel dengan
> wcm1_version1. 3 kategori final: **Padel, Bola, Lifestyle**. Mockup
> homepage (palet navy+amber, menu bar solid referensi BolaSport.com)
> disetujui operator, **dan sudah diimplementasikan ke kode PHP asli**
> (index.php, kategori.php, berita.php, includes/header.php,
> includes/footer.php, dst — nyambung penuh ke data CMS real lewat
> `includes/db.php`, bukan hardcode). Homepage sempat di-redesign lagi
> ambil referensi struktur SindoNews Sports (topbar, sticky nav, hero +
> berita terkait, grid berita terkini, terpopuler + topik tags, footer
> multi-kolom) — warna tetap navy+amber, bukan niru identitas visual
> SindoNews. Permalink final: `/berita/{slug}` & `/kategori/{slug}`.
>
> **Insiden minor yang sudah diperbaiki (15 Agu 2026):** (1) bug base-path
> — link internal awal hardcode absolut ke root domain, padahal dev server
> jalan di subfolder `localhost:8008/wcm1_version2/`, jadi CSS 404 dan
> halaman render polos; sudah difix pakai helper `fe_url()` yang
> auto-detect base path. (2) bug sticky-nav — `.mainnav-wrap` nested di
> dalam `<header>` jadi containing block-nya kependekan buat
> `position: sticky`; sudah difix, nav dipindah jadi sibling `<header>`.
> (3) bug "Invalid parameter number" di halaman artikel — named parameter
> `:id` dipakai dua kali dalam satu query (gak diizinin native prepared
> statement PDO); sudah difix jadi dua nama parameter terpisah. Detail di
> `docs/HANDOFF.md`.

## Fase 0 — Pondasi 🟢 Selesai

Folder `wcm1_version2` dibuat, connect ke Cowork-nya sendiri. Database
MySQL dev lokal `wpm_cms_wcm1_version2` sudah dibuat operator dan sudah
berisi konten asli (bukan kosong — minimal 5 artikel published saat
testing pertama frontend). Domain & hosting production masih belum
ditentukan, jadi Git repo & GSC juga belum ada — itu masuk Fase 5.

## Fase 1 — Backend: Schema & Adaptasi CMS 🟢 Selesai

`cms-admin/` di-clone dari `wcm1_version1` (nearest tentakel yang sudah
bersih dari livescore/`sport_key`), sesuai standar
`wcm1_version1/docs/HANDOFF-CMS-ADMIN.md`. Config DB & secret sudah
dipisah (`DB_NAME` → `wpm_cms_wcm1_version2`, `CMS_AI_ENC_SECRET`
digenerate ulang, `GROWTH_AGENT_DIGEST_TOKEN` direset ke placeholder).
Tabel `pages`, `article_categories`, `article_tags`, `article_tag_map`
sudah auto-created oleh `schema-guard.php` begitu admin panel diakses —
gak perlu migration manual terpisah.

## Fase 2 — Backend: Isi Konten Struktural 🟢 Selesai

3 kategori final (Padel, Bola, Lifestyle) dan artikel asli sudah ada di
database — situs sudah gak kosong lagi pas testing frontend pertama kali
(5 artikel published, headline + related terisi penuh).

## Fase 3 — Frontend: Bangun dari Mockup 🟢 Selesai

Mockup homepage sudah diimplementasikan penuh ke kode PHP asli:
`index.php` (hero + berita terkait, ad slot, grid berita terkini,
terpopuler + topik tags), `kategori.php`, `berita.php`, `404.php`, dan
partial `includes/header.php` / `includes/footer.php` (topbar, sticky
nav kategori, footer multi-kolom). Semua nyambung ke data CMS real lewat
`includes/db.php` (reuse cuma `cms-admin/config/database.php`, bukan
logic tampilan admin) — sudah divalidasi render di browser dev
(`localhost:8008/wcm1_version2/`) dengan data artikel sungguhan. Rename
brand ke BRAVO SPORT 77 juga sudah kelar di semua file frontend.

## Fase 4 — Branding & Polish 🟠 Sebagian

Nama brand final sudah ditentukan: **BRAVO SPORT 77**. Palet warna
mockup (navy + amber) sudah dipakai konsisten di seluruh frontend.
Rename placeholder `WCM1.VERSION2`/`W1V2` sudah selesai di semua file
(frontend + admin panel — `cms-admin/config/app.php`, `login.php`,
`growth-agent-digest.php`, `prompt-control-edit.php`), termasuk sisa
komentar kode internal yang tadinya nyebut "olahraga77.com". Belum: logo
& favicon asli (masih pakai `img/logo-white.png` bawaan clone).

## Fase 5 — Pra-Launch ⚪ Belum mulai

Belum relevan — nunggu Fase 3-4 selesai (rename brand) dan domain
ditentukan dulu. Git repo, `.cpanel.yml`, hosting production, sitemap.xml,
dan favicon semua masuk fase ini.

## Fase 6 — AI Automation Layer ⚪ Belum mulai

Modul Growth Agent ikut ter-clone dari wcm1_version1 — jadi prasyarat
kode sudah ada. Belum aktif dipakai generate konten apapun untuk BRAVO
SPORT 77 — prompt/style rules masih warisan wcm1_version1 (fokus sepak
bola), belum disesuaikan ke 3 kategori final (Padel, Bola, Lifestyle).

---

*Untuk checklist detail proses clone/handoff dan hal yang masih perlu
dikonfirmasi ke operator, lihat `docs/HANDOFF.md`. Standar umum
clone/handoff admin panel ada di `wcm1_version1/docs/HANDOFF-CMS-ADMIN.md`.*
