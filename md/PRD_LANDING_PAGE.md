# PRD: Halaman Depan (Landing / Dashboard) BikinCV

> Dokumen ini melengkapi [PRD.md](PRD.md) khusus untuk penambahan **halaman depan / landing dashboard** di rute `/` dengan memindahkan editor utama ke `/editor` (Opsi 1).

---

## 1. Latar Belakang & Tujuan

### 1.1 Masalah
Saat ini mengunjungi `https://bikincv.anangdev.my.id/` langsung membuka halaman editor split-screen yang padat (`~570 KB` HTML). Untuk pengunjung baru dari media sosial (Threads, IG, LinkedIn, WhatsApp), ini menimbulkan dua kendala:
1. Pengunjung belum langsung memahami nilai jual BikinCV (*100% ATS-friendly, gratis, tanpa login, privasi lokal, 13 template, Poles & Translate AI*).
2. Ukuran halaman depan terasa berat bagi pengunjung pertama di HP maupun untuk SEO & preview tautan.

### 1.2 Tujuan
1. Menyajikan **halaman depan ringan, cepat, dan modern** di `/` yang menjelaskan gambaran BikinCV dalam sekali gulir.
2. Mempertahankan alur **Zero-Login & Privacy-First** — dari `/` cukup **1 klik** untuk masuk ke `/editor` (atau langsung ke template & bahasa pilihan).
3. Menyediakan pengalaman **Light & Dark Mode yang konsisten** menggunakan key `localStorage` yang sama (`bikincv_theme`) dengan editor.
4. Memastikan kompatibilitas penuh dengan seluruh link lama (`?seed=...`, `/cv/translate-ai`, `/cv/refine-ai`, `/cv/refine-ai/quota`, `/login`, `/register`, `/dashboard`, `/cv/save`).

---

## 2. Ruang Lingkup (Scope)

### 2.1 Termasuk (In-Scope)
- Halaman depan / landing dashboard di **`GET /`** (`name('home')`).
- Pemindahan editor CV ke **`GET /editor`** (`name('cv.editor')`).
- Dukungan query parameter pada `/editor`:
  - `?template={id}` — langsung membuka tab **Desain** dengan template pilihan (validasi terhadap 13 template ATS resmi).
  - `?lang={id|en}` — langsung mengatur bahasa template (`id` atau `en`) saat membuka editor.
  - `?seed={slug}` — tetap didukung di `/editor` (dan jika diakses lewat `/?seed={slug}`, redirect otomatis ke `/editor?seed={slug}`).
- Navbar, Hero, Trust Strip, Grid Fitur, Galeri 13 Template (dengan filter), Cara Kerja 3 Langkah, Transparansi Privasi, CTA Penutup, dan Footer.
- Dukungan **Light & Dark Mode** tersinkronisasi (`bikincv_theme`).
- Deteksi **Draft Lokal** di browser pengguna (menampilkan shortcut `"Lanjutkan Draft Anda"` jika terdeteksi ada data di `bikincv_drafts_v1` / `bikincv_draft`).
- Test PHPUnit lengkap + deploy ke `https://bikincv.anangdev.my.id/`.

### 2.2 Tidak Termasuk (Out-of-Scope)
- Sistem login / registrasi / akun pengguna.
- Penyimpanan data CV pengguna ke database server.
- Perubahan pada logika internal 13 template CV atau alur cetak PDF.

---

## 3. Arsitektur Routing & Alur Pengguna

| Rute | Metode | Controller / Handler | Perilaku |
| :--- | :--- | :--- | :--- |
| `/` | `GET` | `ShowLandingController` | Menampilkan halaman depan (`landing.blade.php`). Jika ada query `?seed=...`, redirect `302` ke `/editor?seed=...`. Untuk crawler sosmed tetap mengembalikan HTML Open Graph ringan (`social-preview.blade.php`). |
| `/editor` | `GET` | `ShowCvEditorController` | Menampilkan editor CV utama (`cv-editor.blade.php`). Mendukung `?template=`, `?lang=`, dan `?seed=`. |
| `/cv/translate-ai` | `POST` | `AiTranslateCvController` | Tetap tidak berubah. |
| `/cv/refine-ai` | `POST` | `RefineCvTextController` | Tetap tidak berubah. |
| `/cv/refine-ai/quota` | `GET` | `ShowCvRefineQuotaController` | Tetap tidak berubah. |
| `/login`, `/register`, `/cv/save` | `GET` | Redirect | Redirect ke `/editor` (atau `/` untuk kenyamanan navigasi). |
| `/dashboard` | `GET` | Redirect | Redirect ke `/`. |

```mermaid
flowchart LR
    A["Pengunjung Buka /"] --> B{"Crawler Sosmed?"}
    B -- Ya --> C["social-preview.blade.php (< 2 KB)"]
    B -- Tidak --> D{"Ada ?seed=...?"}
    D -- Ya --> E["Redirect /editor?seed=..."]
    D -- Tidak --> F["Halaman Depan BikinCV (landing.blade.php)"]
    F -->|"Klik Mulai Buat CV"| G["/editor"]
    F -->|"Klik Buat CV English"| H["/editor?lang=en"]
    F -->|"Klik Salah Satu Template"| I["/editor?template={id}"]
    F -->|"Klik Lanjutkan Draft"| G
```

---

## 4. Struktur Section Halaman Depan (`landing.blade.php`)

1. **Sticky Navbar Ringkas**
   - Kiri: Logo `BikinCV`.
   - Tengah (desktop): Link anchor `Fitur`, `Template`, `Cara Kerja`, `Privasi`.
   - Kanan: Toggle Dark/Light Mode (`🌙`/`☀️`) + tombol CTA **`Buka Editor`**.
2. **Hero Section**
   - Badge pill: `● 100% ATS-Friendly · Gratis · Tanpa Login`.
   - Headline: *"Buat CV Standar HRD dalam Hitungan Menit."*
   - Subheadline: Ringkas menjelaskan 13 template 1-kolom ATS, dukungan Indonesia & English langsung, Poles AI, dan ekspor PDF A4 tanpa watermark.
   - CTA Utama: **`Mulai Buat CV`** (`/editor`) + CTA Sekunder: **`Lihat Template`** (`#template`).
   - Shortcut Kontekstual (client-side Alpine/JS):
     - Jika ada draft tersimpan di browser (`localStorage`), tampilkan link kecil: *"Draft tersimpan terdeteksi · **Lanjutkan CV Terakhir →**"*.
     - Link cepat: *"Langsung mode **English (EN) →**"* (`/editor?lang=en`).
   - Sisi Kanan (Desktop): Mockup kartu dokumen A4 realistis dengan lencana hijau **`100% ATS Ready`**.
3. **Trust Strip (4 Angka Kunci)**
   - **`13`** Template 1-Kolom ATS
   - **`Rp 0`** Gratis Tanpa Watermark
   - **`100%`** Tersimpan di Browser
   - **`ID / EN`** Dua Bahasa Instan
4. **Ringkasan Fitur Utama (`#fitur`, Grid 6 Kartu)**
   1. **13 Template 1-Kolom 100% ATS** — bebas tabel/kolom ganda penghambat parser.
   2. **Audit Skor ATS & JD Matcher** — cek kelengkapan & cocokkan kata kunci lowongan secara lokal.
   3. **Poles & Terjemah AI Opsional** — perbaiki kalimat (Cloudflare Workers AI) & terjemahkan EN (Google Gemini AI).
   4. **Dukungan ID & EN Instan** — langsung pilih template English tanpa perlu AI.
   5. **Multi-Draft & Backup JSON** — simpan hingga 15 versi CV di browser.
   6. **Ekspor PDF A4 & Dark Mode** — hasil cetak bersih tanpa watermark + kertas redup nyaman di malam hari.
5. **Galeri Pilihan Template (`#template`)**
   - Filter chips: `Semua (13)`, `Klasik & Korporat (10)`, `Modern & Ekspresif (3)`, `Unggulan Foto (5)`.
   - Menggunakan ulang komponen `<x-template-wireframe :id="..." />` yang sudah ada.
   - Klik kartu template langsung mengarahkan ke `/editor?template={id}` (editor otomatis memilih template tersebut & menampilkan pratinjau live).
6. **Cara Kerja 3 Langkah (`#cara-kerja`)**
   - **01 · Pilih Template & Bahasa** — tentukan 1 dari 13 template ATS dan bahasa ID/EN.
   - **02 · Isi & Poles CV** — lengkapi data, cek skor ATS, dan gunakan Poles AI bila perlu.
   - **03 · Unduh PDF Bersih** — ekspor ke PDF A4 siap kirim ke HRD tanpa watermark.
7. **Section Transparansi Privasi (`#privasi`)**
   - Penjelasan ringkas 3 pilar: penyimpanan lokal `localStorage`, AI bersifat opsional, kontrol penuh via Ekspor/Impor JSON.
8. **CTA Penutup & Footer**
   - Tombol **`Buat CV Sekarang — Gratis`** (`/editor`) + tombol sekunder **`Coba Mode English (EN)`** (`/editor?lang=en`).
   - Footer sederhana dengan link `Editor`, `Privasi`, dan copyright `BikinCV`.

---

## 5. Spesifikasi Teknis & Desain

- **Tech Stack**: Laravel Blade + Alpine.js ringan + Tailwind CSS v4 (menggunakan ulang `app.blade.php` atau layout minimal yang sama dengan no-FOUC dark mode & OG meta tags).
- **Skip Intro Splash di Landing Page**: Intro animasi mini-A4 hanya ditampilkan di `/editor` (atau dilewati di `/`) supaya pengunjung dari sosmed langsung melihat halaman depan secara instan tanpa menunggu 1,8 detik.
- **Performa**: Tidak memuat ke-13 isi Blade template CV penuh di `/` — hanya wireframe SVG ringan (`<x-template-wireframe />`), sehingga ukuran HTML `/` jauh lebih kecil dan skor Lighthouse/PageSpeed meningkat drastis.
- **Responsivitas**: Mobile-first (`360px`–`1440px+`), tidak ada overflow horizontal.
- **Aksesibilitas**: Kontras teks WCAG AA di Light maupun Dark Mode, `aria-label` lengkap pada toggle tema & navigasi.

---

## 6. Rencana Pengujian & Kriteria Penerimaan (Acceptance Criteria)

1. `GET /` mengembalikan `200 OK`, menampilkan Hero, Fitur, Galeri 13 Template, Cara Kerja, Privasi, dan CTA ke `/editor`.
2. `GET /` dengan `User-Agent: WhatsApp/...` tetap mengembalikan `social-preview.blade.php` (`< 10 KB`, `og:image:type="image/jpeg"`).
3. `GET /?seed=contoh` mengembalikan redirect `302` ke `/editor?seed=contoh`.
4. `GET /editor` mengembalikan `200 OK` dengan seluruh fitur editor yang ada (13 template, Poles AI, Translate AI, Multi-Draft, Dark Mode, Pinch-to-Zoom).
5. `GET /editor?template=harvard&lang=en` membuka editor dengan template awal `harvard` dan bahasa `en` tanpa menimpa draft user yang sudah diedit secara tidak sengaja.
6. Seluruh link di halaman depan & tombol kembali di `404.blade.php` valid.
7. `npm run build`, `vendor/bin/pint --dirty --format agent`, dan `php artisan test --compact` lulus 100% (`0 failures`).
8. Deploy ke `https://bikincv.anangdev.my.id/` dan verifikasi live (Google Analytics `G-H48E51RGKH` tetap utuh).

---

## 7. Keputusan Terbuka (Opsional)
Jika ada yang ingin disesuaikan sebelum eksekusi, silakan beri tahu:
- Apakah di footer perlu dicantumkan kredit nama pembuat (misal *"Dibuat oleh Anang"*) atau link GitHub/LinkedIn tertentu?
- Apakah tombol `Lanjutkan Draft` mau tampil hanya jika ada draft di `localStorage`, atau mau selalu menampilkan tombol `Buka Editor` saja?
