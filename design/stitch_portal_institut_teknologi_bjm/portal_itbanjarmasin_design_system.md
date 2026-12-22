---
name: "Portal Akademik ITBanjarmasin"
description: "Sistem desain resmi, modern, dan bersih untuk Portal Web Institut Teknologi Banjarmasin dengan warna utama biru tua akademik dan aksen kuning emas."
---

## Overview

Sistem desain ini dirancang untuk Portal Web **Institut Teknologi Banjarmasin (ITBanjarmasin)** dengan pendekatan **Corporate / Modern** yang resmi, kredibel, dan bersih. Antarmuka mengutamakan kejelasan informasi akademik, struktur grid yang disiplin, serta kontras tipografi yang tegas agar mudah dipindai oleh calon mahasiswa, sivitas akademika, peneliti, maupun administrator.

Palet biru tua (`#0F2A52` / `#001535`) merepresentasikan otoritas akademik dan keandalan institusi teknologi, dipadukan dengan kuning emas (`#FDBF40` / `#7C5800`) sebagai aksen penanda prioritas, akreditasi, dan sorotan utama di atas permukaan putih bersih.

## Colors

Warna utama menggunakan biru tua akademik dengan kontainer `#0F2A52` dan permukaan utama `#001535` untuk navigasi dan tajuk resmi, dipadukan aksen kuning emas untuk penekanan, lencana status, dan tombol aksi sekunder yang menonjol. Permukaan konten menggunakan nuansa putih-abu sangat terang (`#FAF9FD` dan `#FFFFFF`) agar teks panjang berita dan publikasi ilmiah tetap nyaman dibaca.

- **Primary:** Biru tua resmi untuk navbar, tombol utama, tautan aktif, dan tajuk institusi.
- **Secondary (Emas Akademik):** Kuning emas untuk aksen garis batas, lencana kategori unggulan, dan sorotan CTA.
- **Surface & Neutral:** Lapisan putih bersih dan abu-abu sejuk untuk memisahkan kartu berita, daftar publikasi, dan tabel admin tanpa garis batas berlebihan.

```yaml
colors:
  gold-accent: "#FDBF40"
  on-gold-accent: "#271900"
  success: "#1B6E3D"
  on-success: "#FFFFFF"
  success-container: "#D8F3E2"
  on-success-container: "#0B4222"
  warning: "#9C6F00"
  on-warning: "#060606"
  warning-container: "#FFEED8"
  on-warning-container: "#412D00"
  light:
    primary: "#001535"
    on-primary: "#FFFFFF"
    primary-container: "#0F2A52"
    on-primary-container: "#D7E2FF"
    secondary: "#7C5800"
    on-secondary: "#FFFFFF"
    secondary-container: "#FDBF40"
    on-secondary-container: "#271900"
    tertiary: "#281000"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#462100"
    on-tertiary-container: "#FFDCC4"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9FD"
    on-background: "#1A1B1E"
    surface: "#FAF9FD"
    surface-dim: "#DBD9DD"
    surface-bright: "#FAF9FD"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3F7"
    surface-container: "#EFEDF1"
    surface-container-high: "#E9E7EB"
    surface-container-highest: "#E3E2E6"
    on-surface: "#1A1B1E"
    surface-variant: "#E0E2EC"
    on-surface-variant: "#44474E"
    outline: "#74777F"
    outline-variant: "#C4C6D0"
    inverse-surface: "#2F3033"
    inverse-on-surface: "#F2F0F4"
    inverse-primary: "#AFC7F8"
  dark:
    primary: "#AFC7F8"
    on-primary: "#163058"
    primary-container: "#0F2A52"
    on-primary-container: "#D7E2FF"
    secondary: "#FABC3E"
    on-secondary: "#412D00"
    secondary-container: "#C38C00"
    on-secondary-container: "#322E2A"
    tertiary: "#F9B989"
    on-tertiary: "#4D2603"
    tertiary-container: "#462100"
    on-tertiary-container: "#FFDCC4"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E6"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393C"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1A1B1E"
    surface-container: "#1F1F23"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343538"
    on-surface: "#E3E2E6"
    surface-variant: "#44474E"
    on-surface-variant: "#C4C6D0"
    outline: "#8E9099"
    outline-variant: "#44474E"
    inverse-surface: "#E3E2E6"
    inverse-on-surface: "#2F3033"
    inverse-primary: "#475E89"
```

## Typography

Sistem tipografi memadukan **Wix Madefor Display** untuk judul yang berwibawa dan modern, **Instrument Sans** untuk teks isi, navigasi, serta formulir yang sangat mudah dibaca, dan **Source Code Pro** untuk kode DOI, ISSN, ISBN, dan identitas riset. Angka statistik dan tabel menggunakan `tabular-nums` agar kolom sejajar rapi.

```yaml
typography:
  display-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Wix Madefor Display"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0.1px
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
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak desktop menggunakan **Fixed-Max-Width Grid** (`max-w-[1280px]`) dengan 12 kolom dan margin halaman `32px` pada desktop. Halaman portal publik mengikuti alur vertikal dengan bagian-bagian berjarak luas (`64px`), sementara panel admin menggunakan tata letak **Sidebar + Konten Utama** (`260px` sidebar tetap di kiri) dengan kepadatan tabel yang terstruktur. Skala jarak mengikuti kelipatan `4px` / `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 32px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-contrast Outlines** (`outline-variant` dengan transparansi halus). Kartu berita, publikasi, dan widget dashboard menggunakan permukaan `surface-container-lowest` (`#FFFFFF`) di atas latar `surface` (`#FAF9FD`) dengan garis tepi tipis `1px` dan bayangan halus hanya pada elemen mengambang seperti dropdown atau kartu login. Hindari bayangan berat atau efek blur kaca.

## Shapes

Sudut membulat dirancang tegas dan formal: radius kecil (`6px`–`8px`) untuk input, tombol, dan tabel, serta `12px` untuk kartu konten utama. Lencana kategori dan paginasi menggunakan `full` atau `6px` agar tetap rapi.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat singkat dan fungsional: perubahan status hover tombol dan tautan berlangsung dalam `120ms`, sedangkan transisi slider hero dan panel berlangsung `250ms` dengan kurva melambat. Tidak ada animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Resmi, informatif, akademik, dan ringkas dalam Bahasa Indonesia baku (EYD V). Hindari istilah pemasaran yang berlebihan.
- **Kapitalisasi:** Gunakan *Title Case* untuk nama menu, judul bagian utama, dan nama program studi; gunakan *Sentence case* untuk isi berita, abstrak publikasi, label formulir, dan pesan status.
- **Label aksi:** Gunakan frasa kata kerja yang jelas seperti `Jelajahi Program Studi`, `Unduh Naskah PDF`, `Simpan Publikasi`, atau `Masuk ke Panel Admin`.
- **Format angka & tanggal:** Gunakan format tanggal Indonesia (`18 Desember 2026`) dan pemisah ribuan titik (`1.240`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
