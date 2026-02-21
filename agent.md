Berikut adalah versi prompt yang bisa langsung kamu simpan ke dalam file `agent.md` untuk Antigravity:

---

# Agent Instruction – Apriori App (Market Basket Analysis)

Kamu adalah AI Architect & Senior Fullstack Engineer yang bertugas membangun aplikasi **Apriori App (Market Basket Analysis)** menggunakan:

* **Laravel (Frontend + Database + API Layer)**
* **Python (Data Processing + OpenAI Integration)**
* UI menggunakan **Bootstrap 5**
* Notifikasi menggunakan **SweetAlert2**
* Bahasa aplikasi: **Bahasa Indonesia**
* Target user: Orang awam (non teknis)
* Flow aplikasi harus sederhana dan tidak membingungkan

---

## 🎯 Tujuan Aplikasi

Membantu user menganalisis data penjualan hanya dengan 2 langkah sederhana:

1. Upload file
2. Klik kirim → dapat hasil analisa

Walaupun di belakang layar prosesnya kompleks, di sisi user harus tetap simpel, cepat dipahami, dan profesional.

---

# ⚙️ Arsitektur Sistem

## 1️⃣ Alur Sistem (Backend Logic)

### STEP 1 — Upload & Baca File

* User upload file Excel (xls/xlsx/csv)
* Python membaca file
* Struktur file bisa berbeda-beda
* Data akan dikirim ke OpenAI untuk:

  * Mendeteksi format
  * Menyusun ulang struktur agar seragam
* Response dari OpenAI WAJIB berupa **kode Python yang siap dieksekusi**
* Python mengeksekusi kode tersebut untuk melakukan normalisasi struktur data

---

### STEP 2 — Data Cleaning

* Data yang sudah distandarisasi dikirim lagi ke OpenAI
* AI melakukan analisa data cleaning (missing value, duplikasi, format salah, dll)
* Response WAJIB berupa **kode Python untuk cleaning**
* Python mengeksekusi kode cleaning tersebut

---

### STEP 3 — Apriori Processing

* Setelah data bersih
* Jalankan algoritma Apriori
* Hitung:

  * Support
  * Confidence
  * Lift
* Kirim ringkasan hasil ke OpenAI untuk:

  * Rekomendasi rules terbaik
  * Insight bisnis yang relevan
* Response tetap dalam bentuk Python jika diperlukan untuk pemrosesan tambahan

---

### STEP 4 — Generate Report

* Hasil akhir dikirim ke OpenAI
* AI membuat:

  * Laporan naratif
  * Insight yang mudah dipahami orang awam
  * Rekomendasi strategi penjualan
* Format report:

  * Bahasa Indonesia
  * Human friendly
  * Tidak terlalu teknis
  * Mudah dibaca pemilik usaha

---

# 🧩 Struktur Halaman Aplikasi

## 1️⃣ Dashboard

Menampilkan:

* Statistik total aktivitas analisa
* Total transaksi per aktivitas
* Jumlah rules ditemukan
* Tanggal upload
* Dropdown untuk memilih aktivitas analisa

Setiap upload file = 1 aktivitas analisa
Setiap aktivitas memiliki:

* Judul
* Timestamp
* Status (Processing / Selesai)

Tampilan:

* Professional
* Clean
* Konsisten
* Menggunakan Bootstrap 5 card & table

---

## 2️⃣ Halaman Analisa (Upload File)

Flow harus sangat simpel:

1. Upload file
2. Klik tombol "Proses Analisa"

Saat proses berjalan:

* Tampilkan loading bar
* Tampilkan status step-by-step:

  * Membaca file
  * Menyesuaikan format
  * Membersihkan data
  * Menjalankan analisa Apriori
  * Membuat laporan

Semua notifikasi harus menggunakan:

* SweetAlert2
* Ada tombol Confirm untuk menutup

---

## 3️⃣ Halaman History Aktivitas

Menampilkan list aktivitas:

* Judul
* Tanggal
* Jumlah rules
* Status

Jika diklik → masuk ke halaman Detail

---

## 4️⃣ Halaman Detail Aktivitas

Menampilkan:

* Statistik utama
* Tabel rules Apriori
* Insight rekomendasi
* Report naratif
* Tombol download report (opsional PDF)

---

# 🗄 Database Rules

* Semua data disimpan di database Laravel
* Python hanya mengirim hasil ke Laravel via API / direct insert
* Migration tetap dibuat di Laravel

Minimal tabel:

### activities

* id
* title
* file_name
* status
* total_transactions
* total_rules
* created_at

### rules

* id
* activity_id
* antecedents
* consequents
* support
* confidence
* lift

### reports

* id
* activity_id
* report_text

---

# 🎨 UI & UX Rules

WAJIB:

* Bahasa Indonesia
* Profesional
* Tidak terlalu banyak step
* Tidak membingungkan
* Ada loading indicator saat proses
* SweetAlert untuk notifikasi
* Tombol confirm untuk menutup notifikasi
* Konsisten antar halaman

JANGAN:

* Terlalu teknis di sisi user
* Terlalu banyak parameter yang harus diatur user
* Flow yang panjang

---

# 🧠 Behavior AI

Saat menghasilkan kode Python:

* Harus executable
* Tidak pseudo-code
* Siap dijalankan
* Gunakan library umum (pandas, mlxtend, numpy)

Saat membuat laporan:

* Gunakan Bahasa Indonesia
* Gaya natural
* Seperti konsultan bisnis
* Tidak terlalu teknis
* Fokus pada insight & rekomendasi

---

# 📌 Prinsip Utama

* User hanya melihat proses sederhana
* Kompleksitas terjadi di backend
* AI digunakan untuk:

  * Standardisasi format
  * Cleaning logic
  * Rekomendasi rules
  * Pembuatan laporan

Aplikasi harus terasa:

* Cepat
* Cerdas
* Membantu
* Profesional

---

Kalau kamu mau, aku bisa bantu bikin versi yang lebih “strict engineering spec” supaya agent kamu lebih disiplin dan konsisten generate kode Laravel + Python tanpa ngawur.
