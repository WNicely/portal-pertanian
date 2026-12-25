---
name: "Institut Pertanian — Sistem Desain"
description: "Sistem desain modern dan bersih untuk portal akademik serta katalog komoditas Institut Pertanian dengan palet hijau daun dan aksen kuning panen."
---

## Overview

Sistem desain ini dirancang untuk **Institut Pertanian**, sebuah portal akademik dan riset agrikultur modern berbahasa Indonesia. Kepribadian visualnya memadukan kewibawaan institusi pendidikan tinggi dengan kesegaran alam dan produktivitas agraria.

Gaya visual mengusung pendekatan **Corporate / Modern** yang bersih dengan ruang negatif yang lega, tipografi geometris yang tegas namun ramah dibaca, serta hierarki informasi yang jelas bagi calon mahasiswa, dosen, peneliti, mitra industri, dan administrator kebun percobaan. Antarmuka menggunakan mode terang (*light mode*) sebagai tampilan utama agar foto komoditas, berita kampus, dan tabel data tampil jernih di desktop `1366px` maupun mobile `360px`.

## Colors

Palet warna berakar pada **Hijau Daun** (`#1B6B3A` dan turunannya `#005127`) sebagai warna primer yang melambangkan pertumbuhan, keberlanjutan, dan keilmuan agronomi, dipadukan dengan **Kuning Panen** (`#E8A817` / `#FEBB2F`) sebagai aksen untuk penanda status panen, sorotan penting, dan elemen aksi utama. Latar belakang menggunakan putih keabuan bernuansa organik (`#F7FAF3`) agar nyaman di mata.

- **Primary:** Digunakan untuk identitas institusi, tombol aksi utama, tautan aktif, dan aksen navigasi.
- **Secondary / Accent (Kuning Panen):** Digunakan secara terukur untuk lencana sorotan, CTA sekunder, dan indikator fase panen.
- **Surface Tiers:** Permukaan bertingkat dari `#FFFFFF` hingga `#E0E4DD` memisahkan kartu komoditas, panel pengumuman, dan tabel data tanpa ketergantungan pada garis tepi tebal.

```yaml
colors:
  leaf-green: "#1B6B3A"
  harvest-yellow: "#E8A817"
  success: "#1C6C3B"
  warning: "#BD8700"
  light:
    primary: "#005127"
    on-primary: "#FFFFFF"
    primary-container: "#1B6B3A"
    on-primary-container: "#9AE9AB"
    secondary: "#7D5800"
    on-secondary: "#FFFFFF"
    secondary-container: "#FEBB2F"
    on-secondary-container: "#422D00"
    tertiary: "#782C39"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F7FAF3"
    on-background: "#181D18"
    surface: "#F7FAF3"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F1F5ED"
    surface-container: "#EBEFE8"
    surface-container-high: "#E6E9E2"
    surface-container-highest: "#E0E4DD"
    on-surface: "#181D18"
    surface-variant: "#DBE5D9"
    on-surface-variant: "#404940"
    outline: "#707A6F"
    outline-variant: "#BFC9BD"
    inverse-surface: "#2D322D"
    inverse-on-surface: "#EEF2EB"
  dark:
    primary: "#8AD89C"
    on-primary: "#003919"
    primary-container: "#1B6B3A"
    on-primary-container: "#9AE9AB"
    secondary: "#FEBB2F"
    on-secondary: "#422D00"
    secondary-container: "#DC9D01"
    on-secondary-container: "#523900"
    tertiary: "#FFB2BA"
    on-tertiary: "#5C1625"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#101410"
    on-background: "#E0E4DD"
    surface: "#101410"
    surface-container-lowest: "#0B0F0B"
    surface-container-low: "#181D18"
    surface-container: "#1C211C"
    surface-container-high: "#272B27"
    surface-container-highest: "#313631"
    on-surface: "#E0E4DD"
    surface-variant: "#404940"
    on-surface-variant: "#BFC9BD"
    outline: "#899389"
    outline-variant: "#404940"
    inverse-surface: "#E0E4DD"
    inverse-on-surface: "#2D322D"
```

## Typography

Sistem tipografi memadukan **Red Hat Text** untuk judul dan kepala bagian yang berkarakter modern-akademis dengan **Instrument Sans** untuk teks isi, formulir, dan antarmuka tabel agar tetap tajam pada ukuran kecil di layar mobile `360px`. **Red Hat Mono** dipakai untuk kode komoditas, tahun akademik, dan angka tabular.

Setiap level di atas `32px` memiliki pasangan `-mobile` (`<= 32px`) agar keterbacaan di layar sempit tetap proporsional tanpa memotong kata.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Red Hat Text"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Red Hat Text"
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
    lineHeight: 26px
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
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Portal menggunakan **Fixed-Max-Width Grid** (`max-w-[1280px]`) pada viewport desktop `1366px` dengan 12 kolom dan gutter `24px`, serta **Fluid Grid** pada viewport mobile `360px` dengan margin tepi `16px` dan gutter `16px`. Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal antar-bagian tetap konsisten.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  section-lg: 64px
  page-margin: 24px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant` dengan opasitas halus) alih-alih bayangan berat. Kartu komoditas dan berita menggunakan `surface-container-lowest` (`#FFFFFF`) di atas latar `surface` (`#F7FAF3`) dengan batas tipis 1px, sementara elemen mengambang seperti dropdown dan modal menggunakan bayangan lembut bernuansa hijau gelap.

## Shapes

Sudut membulat sedang memberi kesan modern, ramah, dan terstruktur. Kartu dan kontainer utama memakai radius `12px` (`md`) atau `16px` (`lg`), tombol dan input memakai `8px` (`DEFAULT`), sedangkan lencana status panen dan chip kategori memakai `full` (`9999px`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat fungsional, cepat, dan tenang. Perubahan status tombol dan hover kartu merespons dalam `150ms`, sementara pembukaan drawer navigasi mobile atau dialog konfirmasi berlangsung `250ms` dengan kurva perlambatan alami. Seluruh transisi menghormati `prefers-reduced-motion` dan hanya menganimasikan `transform`, `opacity`, serta warna.

```yaml
motion:
  state-change:
    duration: 150ms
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

- **Nada suara:** Informatif, profesional, hangat, dan membumi dalam Bahasa Indonesia baku yang komunikatif.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama menu navigasi, dan nama program studi; *Sentence case* untuk paragraf, label formulir, dan deskripsi kartu.
- **Label aksi:** Gunakan kata kerja spesifik (*"Lihat Detail Komoditas"*, *"Tambah Komoditas"*, *"Simpan Perubahan"*, *"Masuk ke Panel Admin"*), hindari label generik seperti *"OK"* atau *"Kirim"*.
- **Format angka & tanggal:** Gunakan format Indonesia (`12 Mei 2026`, `90–110 Hari`, `Rp 18.500/kg`) dengan `tabular-nums` pada tabel dan metrik.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
