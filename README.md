# Nimonspedia Web Application
# Tugas Besar Milestone 1 IF3110 2025/2026

## Deskripsi Aplikasi Web
Nimonspedia adalah aplikasi web e-commerce yang dibangun menggunakan arsitektur MVC (Model-View-Controller) dengan PHP. Aplikasi ini menyediakan fungsionalitas lengkap untuk pembeli dan penjual, termasuk manajemen produk, keranjang belanja, proses checkout, manajemen pesanan, profil pengguna, dan dashboard penjual. Basis data yang digunakan adalah PostgreSQL, dan seluruh aplikasi di-containerisasi menggunakan Docker dan Docker Compose untuk kemudahan deployment dan pengembangan.

**Fitur Utama:**
-   **Autentikasi Pengguna:** Login, registrasi, dan logout.
-   **Manajemen Profil:** Pembaruan profil pengguna dan perubahan kata sandi.
-   **Manajemen Saldo:** Top-up saldo pengguna.
-   **Produk:** Penemuan produk, tampilan detail produk, dan pencarian produk.
-   **Keranjang Belanja:** Menambah, memperbarui kuantitas, dan menghapus item dari keranjang.
-   **Checkout & Pesanan:** Proses checkout, validasi data checkout, melihat riwayat pesanan, konfirmasi penerimaan pesanan, pengembalian dana, dan unduh resi.
-   **Fitur Penjual:**
    -   Manajemen produk (tambah, edit, hapus).
    -   Manajemen pesanan (lihat, setujui, tolak, set status pengiriman).
    -   Dashboard penjual dengan data performa yang dapat diekspor.
-   **Toko:** Tampilan detail toko.

## Architecture
Aplikasi ini menggunakan asitektur MVC (Model-View-Controller) sederhana:

-   **Model**: Interaksi dengan database dilakukan di sini.
-   **View**: Template HTML berada di sini.
-   **Controller**: Logika bisnis dan routing ditangani di sini. Controller memutuskan template HTML mana yang akan dimuat, melakukan autentikasi/validasi, dan memuat model.

**Alur Permintaan Browser:**
Browser -> Permintaan HTTP ke `public/index.php` (router) -> Controller (autentikasi/validasi/memuat model) -> Memilih antara merender View (HTML) atau mengarahkan ulang atau mengembalikan JSON -> Browser.

## Requirements
Untuk menjalankan aplikasi ini, diperlukan:
-   **Docker**: Untuk mengelola container aplikasi.
-   **Docker Compose**: Untuk mendefinisikan dan menjalankan aplikasi multi-container Docker.

## Cara Instalasi
1.  **Clone Repositori:**
    ```bash
    git clone <URL_REPOSITORI>
    cd milestone-1-tugas-besar-if-3110-web-based-development-k01-20
    ```

2.  **Bangun dan Jalankan Container Docker:**
    Perintah ini akan membangun image Docker dan menjalankan semua layanan yang didefinisikan dalam `docker-compose.yml` (Nginx, PHP-FPM, PostgreSQL).
    ```bash
    docker-compose up --build -d
    ```
    Opsi `-d` akan menjalankan container di latar belakang.

3.  **Memuat Database Dump (Opsional):**
    a.  Pastikan container Docker berjalan (`docker-compose up -d`).
    b.  Salin file `database_dump.sql` ke dalam container `nimonspedia-db`:
        ```bash
        docker cp sql/database_dump.sql nimonspedia-db:/tmp/database_dump.sql
        ```
    c.  Bersihkan database terlebih dahulu (opsional, jika ingin memulai dari awal):
        ```bash
        docker exec nimonspedia-db psql -U nimons_user -d nimonspedia_db -c "DROP SCHEMA public CASCADE; CREATE SCHEMA public;"
        ```
    d.  Jalankan perintah `psql` di dalam container database untuk mengembalikan dump:
        ```bash
        docker exec nimonspedia-db psql -U nimons_user -d nimonspedia_db -f /tmp/database_dump.sql
        ```
        Jika diminta kata sandi, isi `nimons_password`.

4.  **Menjalankan Seeder Secara Manual (Opsional):**
    Jika database perlu diisi dengan data awal menggunakan seeder:
    a.  Pastikan container Docker berjalan.
    b.  Jalankan perintah berikut:
        ```bash
        docker exec nimonspedia-php php /var/www/html/src/scripts/seeder.php
        ```

## Cara Menjalankan Server
Setelah langkah instalasi (terutama langkah 2) selesai, server web akan otomatis berjalan. Aplikasi dapat diakses melalui browser di:

```
http://localhost:8000
```

## Screenshots

<img width="2879" height="1415" alt="image" src="https://github.com/user-attachments/assets/d0c2b026-4a91-48b2-95c0-5a912d5cb166" />
<img width="2876" height="1461" alt="image" src="https://github.com/user-attachments/assets/e92e03c1-fe27-4036-8080-8f3a1b982cd2" />
<img width="2870" height="1461" alt="image" src="https://github.com/user-attachments/assets/eb4861d0-78b7-4e17-944b-9179f02fa6cd" />
<img width="2878" height="1470" alt="image" src="https://github.com/user-attachments/assets/7ad37ff9-0207-4ed3-929b-da7a8ca9bccf" />
<img width="2861" height="1470" alt="image" src="https://github.com/user-attachments/assets/5bcb5575-eb54-4617-ae49-4b6e1459a246" />

<img width="1911" height="1080" alt="image" src="https://github.com/user-attachments/assets/027407b4-bdd8-443e-8d68-583ac614839f" />
<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/3549ba5c-7e26-42a3-ab70-9f6c5b914f3c" />
<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/ffb6223b-0426-4697-a16c-e6a28741b8fc" />
<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/4cf6a083-31bc-46e4-abb0-2e89b1c7dac9" />
<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/d021c514-b177-429d-8347-64e444d9b688" />
<img width="1919" height="971" alt="Screenshot 2025-11-04 234802" src="https://github.com/user-attachments/assets/832832ed-b8ac-4053-ac21-47fd1e1a9261" />

<img width="1918" height="909" alt="image" src="https://github.com/user-attachments/assets/ec6ff219-7daf-4fc6-9425-e3a2bf94464e" />
<img width="1915" height="969" alt="image" src="https://github.com/user-attachments/assets/bac8b3d4-5ad5-4dc9-b645-ef03b0a4267d" />
<img width="1919" height="967" alt="image" src="https://github.com/user-attachments/assets/7b567d8e-fe9a-4555-afb5-8439f0c6dde9" />
<img width="1919" height="970" alt="image" src="https://github.com/user-attachments/assets/4d06eb6c-2108-4f00-b6bd-71b2aa2e20ed" />
<img width="1917" height="962" alt="image" src="https://github.com/user-attachments/assets/75bd02b4-5f07-4f9b-8092-e04f4f63e2f1" />
<img width="1917" height="962" alt="image" src="https://github.com/user-attachments/assets/24adaa01-f701-4f67-bc29-d437940416eb" />
<img width="1919" height="971" alt="image" src="https://github.com/user-attachments/assets/2cb9ad9a-c26e-4600-b738-d628041ea2fb" />
<img width="1919" height="971" alt="image" src="https://github.com/user-attachments/assets/af653d05-0b9e-48c8-9dd7-b0d4b360070a" />
<img width="626" height="970" alt="Screenshot 2025-11-04 235331" src="https://github.com/user-attachments/assets/18dd4ec4-7ae6-4bc2-805b-7ce3dd117734" />
<img width="626" height="972" alt="Screenshot 2025-11-04 235403" src="https://github.com/user-attachments/assets/258f0dc3-2455-4026-8a77-9a720df264df" />


## Lighthouse

<img width="2879" height="1543" alt="image" src="https://github.com/user-attachments/assets/c62289a0-aebc-4993-8f59-241dfddc0f13" />
<img width="2879" height="1552" alt="image" src="https://github.com/user-attachments/assets/10300048-7e9f-47b7-93ea-a9c7ba8671cd" />
<img width="2879" height="1549" alt="image" src="https://github.com/user-attachments/assets/148f8f4b-8cd3-47c3-bf74-492166df6ace" />
<img width="2879" height="1550" alt="image" src="https://github.com/user-attachments/assets/c0157238-da9f-4af9-a220-7bc580d70613" />
<img width="2878" height="1548" alt="image" src="https://github.com/user-attachments/assets/8f7d79a2-298e-455d-9509-4eb4d3c7f4fb" />
<img width="2879" height="1543" alt="image" src="https://github.com/user-attachments/assets/11f6d320-e78a-4d87-abea-f0ece3a49e53" />
<img width="2879" height="1375" alt="image" src="https://github.com/user-attachments/assets/c98d3522-01e5-4156-ac6b-02ad222a2077" />
<img width="2878" height="1385" alt="image" src="https://github.com/user-attachments/assets/cf79da9a-62f8-479c-8fee-333c203d839a" />


## Pembagian Tugas


| Fitur | Server-side | Client-side |
| :--- | :--- | :--- |
| Autentikasi, session management, hashing password, data seeding, filter, advanced search | 13523011 | 13523011 |
| Product discovery, server-side pagination, logic detail produk/toko, UI/UX, lazy loading | 13523019 | 13523019 |
| Cart persistence, logic balance management, logic checkout, header, global variable css, arsitecture | 13523057 | 13523057 |
| Logic CRUD produk seller, logic order management, logic order history buyer | 13523047 | 13523047 |
