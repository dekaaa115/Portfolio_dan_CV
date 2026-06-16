# Portfolio & CV Project — Muhammad Deka Maulana (2311102148)

Repositori ini berisi dua proyek utama yang dibangun sebagai bagian dari tugas mata kuliah Aplikasi Berbasis Platform. Proyek ini mendemonstrasikan implementasi website modern menggunakan framework **Laravel 12** dengan pendekatan **Native Frontend (HTML, CSS, JS)** dan integrasi **AJAX**.

## 📂 Struktur Repositori

| Folder | Deskripsi |
| --- | --- |
| `portfolio-deka/` | Website portofolio interaktif yang menampilkan profil, keahlian, dan proyek. |
| `cv-deka/` | Curriculum Vitae digital dengan desain profesional dan modern. |

---

## 🚀 Fitur Utama

1.  **Native Stack:** Frontend dibangun murni menggunakan HTML5, CSS3 (Flexbox/Grid), dan Vanilla JavaScript tanpa framework CSS/JS tambahan.
2.  **Modern UI:** Menggunakan konsep desain *Glassmorphism* dengan efek transparan dan blur.
3.  **Real AJAX Integration:** Pengiriman form kontak dan verifikasi data dilakukan di latar belakang (asynchronous) menggunakan Fetch API tanpa me-refresh halaman.
4.  **Responsive Design:** Tampilan yang optimal baik di perangkat desktop maupun mobile.
5.  **Dynamic Weather & Quotes:** Integrasi API publik (Open-Meteo & DummyJSON) untuk menampilkan cuaca lokal dan kutipan motivasi harian.

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** PHP 8.x, Laravel 12
* **Frontend:** Native HTML, Native CSS (Variables), Native JavaScript (ES6+)
* **Komunikasi Data:** AJAX (Fetch API) & JSON
* **Tools:** Git, Composer, GitHub

---

## 📸 Tampilan Website (Output)

### 1. Website Portofolio
Website ini berfungsi sebagai pusat informasi mengenai pengalaman dan proyek yang sedang dikembangkan.
![Preview Portfolio](/assets/portfolio-1.png)
![Preview Portfolio](/assets/portfolio-2.png)
![Preview Portfolio](/assets/portfolio-3.png)
![Preview Portfolio](/assets/portfolio-4.png)
![Preview Portfolio](/assets/portfolio-5.png)
![Preview Portfolio](/assets/portfolio-6.png)
![Preview Portfolio](/assets/portfolio-7.png)
![Preview Portfolio](/assets/portfolio-8.png)
![Preview Portfolio](/assets/portfolio-9.png)

### 2. Website Curriculum Vitae (CV)
CV digital yang menyajikan detail pendidikan, keahlian teknis secara mendalam, dan pengalaman profesional.
![Preview CV](/assets/cv-1.png)
![Preview CV](/assets/cv-2.png)
![Preview CV](/assets/cv-3.png)

---

## ⚙️ Cara Menjalankan Proyek Secara Lokal

Untuk menjalankan salah satu proyek, ikuti langkah-langkah berikut:

1.  **Clone Repositori:**
    ```bash
    git clone [https://github.com/dekaaa115/Portfolio_dan_CV.git](https://github.com/dekaaa115/Portfolio_dan_CV.git)
    cd Portfolio_dan_CV
    ```

2.  **Masuk ke Folder Proyek (Pilih salah satu):**
    ```bash
    cd portfolio-deka
    # atau
    cd cv-deka
    ```

3.  **Instalasi Dependency:**
    ```bash
    composer install
    ```

4.  **Konfigurasi Environment:**
    Salin file `.env.example` menjadi `.env`. Karena proyek ini tidak menggunakan database, pastikan driver session/cache diatur ke `file`.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5.  **Jalankan Server:**
    ```bash
    php artisan serve
    ```
    Buka `http://localhost:8000` di browser Anda.

---

## 👤 Profil Pengembang

* **Nama:** Muhammad Deka Maulana
* **Status:** Mahasiswa S1 Teknik Informatika
* **Institusi:** Telkom University Purwokerto
* **Github:** [@dekaaa115](https://github.com/dekaaa115)

---
© 2026 Muhammad Deka Maulana.