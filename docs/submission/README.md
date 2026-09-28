# Berkas Submission Progress UKPL — DigiPay

Arsip ini berisi seluruh berkas yang dibutuhkan untuk pengumpulan laporan progress proyek mata kuliah **Uji Kualitas Perangkat Lunak (UKPL)**.

**Kelompok:** 

Khoiri Faldi Marwan Hakim, 

M. Zacky Makarim, 

Saskia Dwi Purnama


**Program Studi:** Informatika, Fakultas Teknik, Universitas Jenderal Soedirman

---

## Daftar Berkas

| Kebutuhan Tugas | Berkas |
|---|---|
| Laporan hasil pengolahan data | `pdf/laporan-pengolahan-data.pdf` |
| File pengolahan (Excel) | `pengolahan-data-digipay.xlsx` |
| File responses / raw data pengujian | `raw-data/jmeter-pilot-10vu-30s.csv` `raw-data/jmeter-25vu-60s.csv` `raw-data/jmeter-50vu-90s.csv` |
| Bukti proses pengujian (pengganti share GForm) | `evidence/screenshots/` (5 PNG: dashboard JMeter 10/25/50 VU + Lighthouse landing/login) |
| Jurnal referensi minimal 3 PDF | `references/` (3 file PDF) |
| Draft jurnal JUTIF | `pdf/draft-jurnal-jutif.pdf` |

---

## Metode Pengujian

Penelitian ini menggunakan **load testing**, bukan survei/kuesioner Google Form.

- **Apache JMeter 5.6.3** — load test bertahap 10, 25, dan 50 virtual users pada endpoint GET publik (`/`, `/login`, `/up`). Raw data disimpan dalam format CSV di folder `raw-data/`.
- **Google Lighthouse 13.5.0** — audit performa frontend dijalankan 5 kali untuk halaman landing dan login. Laporan lengkap di folder `lighthouse/`.

### Ringkasan Hasil

| Skenario | Sampel | Mean RT | Throughput | Error |
|---|---|---|---|---|
| 10 VU / 30s | 245 | 6,47 ms | 8,68 req/s | 0% |
| 25 VU / 60s | 1.175 | 6,03 ms | 20,10 req/s | 0% |
| 50 VU / 90s | 3.225 | 5,80 ms | 36,38 req/s | 0% |

| Halaman | Median Performance | Median LCP |
|---|---|---|
| Landing | 91 | 2.809 ms |
| Login | 92 | 2.654 ms |

> **Catatan:** Pengujian dilakukan di lingkungan lokal (localhost). Halaman authenticated, transaksi, dan deployment produksi belum diuji.

---

## Referensi Jurnal

Detail lengkap ada di `REFERENSI.md`.

1. Tejaya et al. — *Pengujian Website Invitees Menggunakan Metode Load Testing dengan Apache JMeter* — KHARISMA Tech, 2023
2. Indrianto — *Performance Testing on Web Information System Using Apache JMeter and BlazeMeter* — JIITUJ, 2023
3. Permatasari — *Pengujian Aplikasi menggunakan metode Load Testing dengan Apache JMeter pada Sistem Informasi Pertanian* — JUSTIN, 2020
