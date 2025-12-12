# Nimonspedia Web Application
## Tugas Besar Milestone 2 IF3110 Web Based Development 2025/2026

## Deskripsi Aplikasi Web
Nimonspedia adalah aplikasi web e-commerce berbasis marketplace yang dikembangkan secara bertahap.  
Pada **Milestone 2**, Nimonspedia diperluas dengan fitur **real-time**, **React Single Page Application (SPA)**, serta **sistem administrasi**, sambil tetap mempertahankan seluruh fungsionalitas dari Milestone 1.

Aplikasi menggabungkan **PHP (legacy backend)**, **Node.js (real-time & admin backend)**, dan **React (modern UI)**, dengan **Nginx** sebagai reverse proxy. Sistem mendukung fitur lelang (auction), chat real-time, push notification, feature flags, serta dashboard admin.

---

## Fitur Utama Milestone 2

### 1. Fitur Buyer
- Auction:
  - Melihat daftar lelang aktif dan terjadwal
  - Countdown timer real-time
  - Bid real-time tanpa refresh
  - Riwayat bid dan status pemenang
- Chat:
  - Chat real-time dengan seller
  - Text, image, dan item preview
  - Typing indicator dan read receipt
- Push Notification:
  - Chat notification
  - Auction notification (outbid, win, ending soon)
  - Order status notification
- Pengaturan preferensi notifikasi
- Integrasi penuh dengan fitur Milestone 1 (produk, order, saldo, dll)

### 2. Fitur Seller
- Auction Management:
  - Membuat auction dari produk
  - Melihat status auction secara real-time
  - Menghentikan atau membatalkan auction
  - Order otomatis terbentuk saat auction selesai
- Chat real-time dengan buyer
- Penanda produk yang sedang dilelang
- Push notification untuk chat, auction, dan order

### 3. Fitur Admin
- Admin Login berbasis JWT
- Admin Dashboard (React):
  - Manajemen user (buyer & seller)
  - Search dan filter user
  - Feature Flags per user
  - Global Feature Flags (maintenance mode)
- Proteksi endpoint admin menggunakan JWT

### 4. Fitur Sistem
- WebSocket (Socket.io) untuk chat dan auction
- Push Notification menggunakan Service Worker
- Feature Flags (auction, chat, checkout)
- Pagination (termasuk cursor-based pagination)
- Load testing untuk endpoint produk
- Dockerized environment

---

## Bonus (Dikerjakan Seluruhnya)

- ✅ All Responsive Web Design  
- ✅ UI/UX menyerupai Tokopedia  
- ✅ Review & Rating System:
  - Rating & review setelah order diterima
  - Moderasi review oleh admin
  - Balasan review oleh seller
- ✅ Payment Webhook Integration:
  - Integrasi payment gateway (sandbox / mock)
  - Webhook dengan idempotency
  - Update saldo & status order otomatis
- ✅ Google Lighthouse:
  - Performance ≥ 80
  - Accessibility & Best Practices ≥ 90
  - Bukti screenshot dilampirkan

---

## Arsitektur Sistem

Aplikasi menggunakan arsitektur **multi-backend**:

### Komponen Utama
- **Nginx**
  - Reverse proxy
  - Static file server React
  - WebSocket proxy
- **PHP Backend**
  - Menangani seluruh fitur Milestone 1
  - REST API untuk React
  - Session-based authentication
- **Node.js Backend**
  - WebSocket server (chat & auction)
  - Admin authentication (JWT)
  - Push notification
  - Auction logic
  - Admin REST API
- **React SPA**
  - Auction Page
  - Chat Page
  - Admin Dashboard
- **Database**
  - PostgreSQL (shared oleh PHP & Node.js)

---

## Teknologi yang Digunakan

- **Frontend**
  - React (Vite)
  - React Router
  - Socket.io Client
  - Fetch API / Axios
  - Tailwind CSS (tanpa UI library)

- **Backend**
  - PHP (native)
  - Node.js (Express + Socket.io)
  - JWT
  - Web Push API

- **Database**
  - PostgreSQL

- **DevOps**
  - Docker
  - Docker Compose
  - Nginx

---

## Requirements

Untuk menjalankan aplikasi:
- Docker
- Docker Compose
- Browser modern (Chrome / Firefox)

---

## Cara Instalasi

1. **Clone Repository**
   ```bash
   git clone <URL_REPOSITORI>
   cd nimonspedia
2. **Cara Menjalankan Aplikasi**
   Setelah container berjalan, aplikasi dapat diakses melalui:
   Buyer / Seller App: `http://localhost:8000` (gunakan browser yang berbeda)
   Admin Dashboard: `http://localhost:8000/admin`

## Screenshot Aplikasi
<img width="1919" height="917" alt="image" src="https://github.com/user-attachments/assets/fb43fcd9-8b6e-498a-9094-fe1b5f163f44" />
<img width="1890" height="928" alt="image" src="https://github.com/user-attachments/assets/bf388782-3fd3-4fa7-9bca-ef56de5666a3" />
<img width="1911" height="938" alt="image" src="https://github.com/user-attachments/assets/f9131f7c-2b25-482d-8a46-5a712b39c982" />
<img width="1919" height="908" alt="image" src="https://github.com/user-attachments/assets/9503e2a2-5f58-464a-ac4d-3359a396aaf1" />
<img width="1919" height="911" alt="image" src="https://github.com/user-attachments/assets/f188f83b-3f23-46ca-ba0c-19bc8392afdf" />
<img width="1918" height="913" alt="image" src="https://github.com/user-attachments/assets/8b406bce-8a5a-4e1a-a71b-df6ea27ffe03" />
<img width="1919" height="917" alt="image" src="https://github.com/user-attachments/assets/a0f70b42-cf8d-4226-8c93-4c41cd4dd568" />
<img width="1919" height="921" alt="image" src="https://github.com/user-attachments/assets/3727c21b-08a1-442d-a0a7-d733e3a0903b" />

## Pembagian Tugas

| Fitur | Server-side | Client-side |
| :--- | :--- | :--- |
| **Setup & Infrastruktur**<br>Repository setup, semantic commit, Docker, docker-compose, Nginx reverse proxy, React build serving | 13523011 | 13523011 |
| **Admin System**<br>JWT authentication, admin REST API, feature flags (user & global), proteksi endpoint | 13523011 | 13523011 |
| **Admin Dashboard UI**<br>Login admin, user management, feature flags UI, global flags | 13523011 | 13523011 |
| **Auction System**<br>Schema auction & bids, WebSocket bidding, timer logic, auto-create order saat auction selesai | 13523057 | 13523057 |
| **Auction UI**<br>Auction list, auction detail, countdown real-time, bid history, seller control | 13523011 | 13523057 |
| **Chat System**<br>Schema chat, WebSocket messaging, typing indicator, read receipt | 13523019 | 13523019 |
| **Chat UI**<br>Chat sidebar, chat room UI, infinite scroll, unread badge, responsive layout | 13523019 | 13523019 |
| **Push Notification**<br>Push API, subscription handling, service worker, trigger notifikasi (chat, auction, order) | semua | semua |
| **Product & Seller Management (Update M2)**<br>Integrasi auction ke produk, validasi produk sedang dilelang | 13523047 | 13523047 |
| **Payment & Webhook (Bonus)**<br>Integrasi payment gateway (sandbox/mock), webhook, idempotency, update saldo & order | 13523047 | 13523047 |
| **Review & Rating System (Bonus)**<br>Review API, rating, moderasi admin, balasan seller | 13523047 | 13523047 |
| **UI/UX & Responsiveness (Bonus)**<br>Tokopedia-style UI, responsive all pages (desktop & mobile) | semua | semua |
| **Performance & Quality (Bonus)**<br>Google Lighthouse, optimasi performance & accessibility | semua | semua |
