# 10 · Panduan UI/UX

Acuan visual: tema **Soft UI Dashboard Tailwind v1.0** (Creative Tim, lisensi MIT) yang diterapkan ke purwarupa di <https://posfnb.semestateknologiutama.com/>. Purwarupa tidak memakai Tailwind; kelas utilitas template diterjemahkan ke token dan komponen CSS biasa di `assets/style.css`. Implementasi Vue wajib memakai token yang sama (bagian 1 berkas itu).

## 10.1 Token desain

### Warna

| Token | Terang | Gelap | Pemakaian |
|---|---|---|---|
| `--brand-700` | #cb0c9f | #f27bd9 | Teks tautan, harga, kode, aksen |
| `--brand-400` | #e293d3 | #a8418f | Garis fokus input, meja terisi |
| `--brand-100` / `--brand-050` | #fbe6f6 / #fdf3fb | #3a1a3a / #26162c | Latar pilihan aktif, baris total |
| `--grad-primary` | #7928ca → #ff0080 | sama | Tombol utama, ubin ikon menu aktif & KPI, badge peran, angka header |
| `--grad-dark` | #141727 → #3a416f | #343b66 → #5d679a | Toast, tooltip, total tagihan, ubin KPI kedua, sakelar aktif |
| `--grad-success / warning / danger / info / secondary` | #17ad37→#98ec2d · #f53939→#fbcf33 · #ea0606→#ff667c · #2152ff→#21d4fd · #627594→#a8b8d8 | sama | Badge status, kartu menu per kategori |
| `--surface-000/100/200/300` | #fff / #f8f9fa / #e9ecef / #dee2e6 | #1a1f37 / #111322 / #252b48 / #303759 | Kartu / latar / kontrol / trek |
| `--ink-900/700/500/400` | #344767 / #67748e / #7b879e / #8f9bb3 | #f1f3fa / #bcc4d9 / #949eb8 / #7b86a3 | Judul / teks / sekunder / samar |
| `--signal-low` | #139130 | #6fdc7f | Aman, lunas, kembalian |
| `--signal-medium` | #b86e00 | #fbcf33 | Menipis, peringatan |
| `--signal-high` | #d9480f | #ffa066 | Reservasi, catatan dapur, tiket ≥ 10 menit |
| `--signal-critical` | #d10a0a | #ff7a85 | Habis, gagal, tiket ≥ 20 menit |
| `--chart-1` / `--chart-2` | #cb0c9f / #3a416f | #e04cbd / #8f9be0 | Seri grafik utama / kedua |

Gradasi memakai arah Soft UI `bg-gradient-to-tl` (310°). Warna sinyal hanya untuk status, bukan untuk membedakan seri grafik.

### Tipografi

| Peran | Huruf | Ukuran |
|---|---|---|
| Judul halaman, judul modal, merek | Open Sans 700 | 24 / 18 / 15 px |
| Teks antarmuka | Open Sans 400–600 | 14 px |
| Angka (KPI, harga, tabel angka, nomor meja) | Open Sans 600–700, `tabular-nums` | 13–30 px |
| Label kapital (kepala tabel, badge, tombol) | Open Sans 700, huruf kapital | 10,5–12 px |
| Struk & kode | SFMono / Menlo / Consolas | 12 px |

### Bentuk & ruang

- Jarak: kelipatan 4 (`--space-1` 4 px s.d. `--space-9` 64 px); jarak antar-kartu 24 px.
- Sudut: 7 (badge), 8 (tombol, input, ubin ikon), 12 (kontrol besar, tiket), 16 (kartu, modal, panel).
- Bayangan Soft UI: `--shadow-soft-xl` untuk kartu; `--shadow-soft-md` untuk tombol; `--shadow-soft-2xl` untuk ubin ikon; `--shadow-soft-3xl` saat kartu di-hover; `--shadow-primary-outline` untuk fokus input.
- Kartu tidak bergaris; pemisahan bidang memakai bayangan dan latar `surface-100`.

## 10.2 Kerangka halaman

```
┌───────────────┬──────────────────────────────────────────────┐
│ Bilah sisi    │  Grup modul · Outlet (breadcrumb)            │
│ (transparan)  │  Judul halaman          ┌───────────┐ [Aksi] │
│ • merek       │  Deskripsi singkat      │ ANGKA     │        │
│ • grup modul  │                         └───────────┘        │
│ • ubin ikon   ├──────────────────────────────────────────────┤
│ • menu aktif  │  Konten: KPI → strip ringkasan → kartu/      │
│   = kartu     │  tabel/grafik                                │
│   putih       │                                              │
│ • tema, kartu │                                              │
│   pengguna    │                                              │
└───────────────┴──────────────────────────────────────────────┘
```

- **Header ringkas** untuk Kasir dan Layar Dapur agar ruang kerja maksimal.
- **≤ 1024 px:** bilah sisi menjadi laci putih melayang (sudut 16 px) dengan latar gelap semi-transparan; dibuka lewat tombol ☰ di header.
- **≤ 560 px:** grid satu kolom; grid menu kasir dua kolom.

## 10.3 Komponen

| Komponen | Spesifikasi | Dipakai di |
|---|---|---|
| Ubin KPI | Label 14 px, angka 22 px tebal, ubin ikon 48 px bergradasi di kanan atas, catatan di bawah | Dasbor, Kas |
| Strip ringkasan | Sel label kapital 10,5 px + angka 17 px tebal, dipisah garis tipis | Hampir semua halaman |
| Badge status | Gradasi Soft UI, teks putih kapital 10,5 px tebal, sudut 7 px | Status stok, PO, food cost, peran |
| Chip filter (pil) | Putih dengan bayangan; terpilih = gradasi utama, teks putih | Kategori menu, status PO |
| Segmented control | Latar `surface-200`, tombol aktif putih dengan bayangan tipis (nav-pills Soft UI) | Periode, tipe pesanan, cara masuk |
| Tabel | Kepala kapital 10,5 px tanpa latar; baris bergaris tipis; hover `surface-100`; angka rata kanan | Semua daftar |
| Kartu menu kasir | Area ikon 80 px bergradasi per kategori, nama, harga fuchsia, "Bisa dibuat ±N porsi" | Kasir |
| Tiket dapur | Lokasi, no. order, timer berwarna, daftar qty × item + catatan oranye | Layar dapur |
| Modal | Sudut 16 px, judul 18 px tebal, footer tombol kanan | Semua form |
| Alert | Gradasi status (peringatan / info / bahaya), teks putih tebal 13 px, garis tepi terang, sudut 8 px | Peringatan di form, galat API, galat masuk |
| Toast | Gradasi gelap di tengah bawah, hilang 3,2 detik | Umpan balik aksi |
| Kontrol terkunci | Opasitas .5, kursor *not-allowed*, tooltip "Perlu izin: …" | RBAC |

## 10.4 Pola interaksi

1. **Umpan balik setiap aksi:** toast menyebut hasil konkret, mis. "GRN/2609/067 diposting · stok bertambah Rp 1.240.000".
2. **Konfirmasi di dalam halaman** untuk aksi berisiko (batalkan PO, atur ulang data, void), tanpa dialog `confirm()` peramban.
3. **Galat menjelaskan penyebab dan jalan keluar**, mis. "Stok bahan Nasi Rendang Sapi tidak cukup. Cek persediaan."
4. **Status selalu terbaca tanpa warna saja:** chip berisi teks, dan timer dapur menampilkan menit.
5. **Kasir bisa dioperasikan dengan sentuhan:** target ≥ 44 px, PIN pad 54 px, tombol Bayar besar di bawah panel pesanan.
6. **Angka keuangan** selalu rata kanan dengan `tabular-nums`; negatif ditampilkan "−Rp 9.500" berwarna kritis.

## 10.5 Daftar layar

| Layar | Purwarupa | Catatan untuk produksi |
|---|---|---|
| Masuk (email / PIN) | Ada | Tambah "lupa kata sandi" via email |
| Dasbor | Ada | Data dari `/dashboard` |
| Kasir + pembayaran + struk | Ada (termasuk batal bill) | Tambah split bill, indikator luring, antrean sinkron |
| Meja & pesanan | Ada | Tambah pindah/gabung meja |
| Layar dapur | Ada | Mode layar penuh, bunyi |
| Riwayat penjualan | Ada (termasuk void) | Tambah ekspor |
| Standar menu & resep | Ada | Tambah unggah foto, riwayat harga |
| Pembelian (PO, GRN, hutang, saran) | Ada | Tambah PDF PO & kirim |
| Pemasok | Ada | |
| Persediaan (stok, kartu, opname, waste) | Ada | Tambah draf opname |
| Kas & biaya | Ada | Unggah lampiran ke server |
| Laporan penjualan / keuangan / persediaan | Ada | Tambah rentang kustom & ekspor nyata |
| Pengguna & akses | Ada | |
| Pengaturan | Ada | Tambah daftar diskon & tes printer |
| Buka/tutup shift | Belum | Baru (FR-POS-18) |
| Tutup hari & tutup bulan | Belum | Baru ([4.9](04-alur-bisnis.md#49-kas-harian--tutup-hari), [4.10](04-alur-bisnis.md#410-tutup-bulan)) |

## 10.6 Grafik

- Satu seri memakai `--chart-1` tanpa legenda; seri kedua `--chart-2`; judul kartu menyebut seri.
- Batang bersudut 4 px dengan jarak antar-batang; garis kisi putus-putus `--chart-grid`; label sumbu 11 px.
- Setiap batang punya tooltip berisi tanggal/jam, nilai Rupiah, dan jumlah transaksi.
- Tidak memakai dua sumbu Y. Dua ukuran berbeda ditampilkan di dua grafik terpisah.
