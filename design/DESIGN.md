---
name: "Portal Kemahasiswaan Politeknik"
description: "Sistem desain bersih dan modern berbahasa Indonesia untuk portal kemahasiswaan politeknik dengan aksen biru tua akademik (#1E40AF) di atas latar abu sangat muda."
---

## Overview

Portal Kemahasiswaan Politeknik dirancang dengan pendekatan **Corporate / Modern** yang bersih, terstruktur, dan ramah mahasiswa. Antarmuka mengutamakan kejelasan informasi akademik dan kegiatan Unit Kegiatan Mahasiswa (UKM) melalui hirarki tipografi yang tegas, kartu membulat di atas latar abu sangat muda, serta penggunaan warna biru tua institusional (#1E40AF) untuk aksi utama dan penanda identitas kampus.

## Colors

Palet warna berpusat pada biru tua politeknik (`primary: "#1E40AF"`) yang memberikan kesan profesional, kredibel, dan energik. Latar belakang menggunakan abu-abu sangat muda (`surface: "#F8FAFC"`) agar kartu putih (`surface-container-lowest: "#FFFFFF"`) tampil menonjol secara alami tanpa bayangan berat.

- **Primary (`#1E40AF`):** Tombol aksi utama, tautan aktif, penanda kategori, dan elemen identitas kampus.
- **Secondary (`#525C87`):** Elemen pendukung, badge kategori netral, dan ikon sekunder.
- **Tertiary (`#A23F13`):** Aksen hangat untuk pengumuman penting atau tenggat waktu agenda.
- **Surface & Neutral:** Latar halaman `#F8FAFC` dengan kartu `#FFFFFF` dan batas halus `#E2E8F0`.

```yaml
colors:
  primary: "#1E40AF"
  on-primary: "#FFFFFF"
  primary-container: "#DDE1FF"
  on-primary-container: "#001453"
  secondary: "#525C87"
  on-secondary: "#FFFFFF"
  secondary-container: "#EFEFFF"
  on-secondary-container: "#242E56"
  tertiary: "#A23F13"
  on-tertiary: "#FFFFFF"
  tertiary-container: "#FFDBCE"
  on-tertiary-container: "#380D00"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
  surface: "#F8FAFC"
  on-surface: "#0F172A"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F1F5F9"
  surface-container: "#E2E8F0"
  surface-container-high: "#CBD5E1"
  on-surface-variant: "#272D3D"
  outline: "#5B6275"
  outline-variant: "#CBD5E1"
```

## Typography

Tipografi menggunakan pasangan font sans-serif modern: **Mulish** untuk judul dan kepala bagian karena karakternya yang geometris dan tegas, dipadukan dengan **Instrument Sans** untuk teks isi, label, dan antarmuka tabel agar tetap nyaman dibaca di layar desktop (1366 px) maupun mobile (360 px). **Spline Sans Mono** digunakan untuk angka tanggal kalender, kode, dan jam kegiatan dengan `tabular-nums`.

```yaml
typography:
  display-lg:
    fontFamily: "Mulish"
    fontSize: 56px
    fontWeight: 800
    lineHeight: 64px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Mulish"
    fontSize: 36px
    fontWeight: 800
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Mulish"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Mulish"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Mulish"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Mulish"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** pada desktop (`max-w-[1280px]` di dalam kanvas `1366px`) dengan 12 kolom dan jarak antar kolom `24px`, serta **Fluid Grid** 1 kolom pada mobile (`360px`) dengan margin sisi `16px`. Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal yang konsisten antar bagian halaman.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 72px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-contrast Outlines**. Latar belakang utama `#F8FAFC` memisahkan kartu putih `#FFFFFF` dengan garis tepi tipis `1px` (`outline-variant`) dan bayangan sangat lembut pada elemen interaktif saat di-hover. Hindari bayangan tebal atau efek glassmorphism/blur yang berlebihan.

## Shapes

Seluruh kartu, tombol, kolom input, dan badge menggunakan sudut membulat yang konsisten untuk memberikan kesan modern dan ramah.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung cepat dan halus pada properti `color`, `background-color`, `transform`, dan `opacity`. Elemen interaktif merespons dalam `150ms` dengan kurva `ease-out`, sementara panel atau modal menggunakan `200ms`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Bahasa & Nada:** Bahasa Indonesia baku namun komunikatif, informatif, dan profesional khas lingkungan pendidikan tinggi vokasi (politeknik).
- **Kapitalisasi:** Sentence case untuk isi dan deskripsi; Title Case untuk nama UKM, Program Studi, dan judul halaman.
- **Label Tombol:** Gunakan frasa kata kerja yang jelas seperti *Jelajahi UKM*, *Lihat Detail*, *Tambah UKM*, *Simpan Perubahan*, *Masuk ke Dashboard*.
- **Format Tanggal & Jam:** Gunakan format Indonesia seperti `14 Mei 2026` dan `09.00 – 12.00 WIB`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
