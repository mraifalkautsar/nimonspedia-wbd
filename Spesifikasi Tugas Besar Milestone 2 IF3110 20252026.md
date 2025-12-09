# **Spesifikasi Tugas Besar Milestone 2 IF3110 Web Based Development: Nimonspedia**

## Tim Asisten Lab Pemrograman 2022

| Versi | : 1 |
| :---- | :---- |
| Tgl. Revisi Terakhir | : **\-** |
| Deadline | : **Selasa 9 Desember 2025 pukul 22.10 WIB**  |

Revisi:

\-

 

# **Daftar Isi** {#daftar-isi}

[**Daftar Isi	2**](#daftar-isi)

[**Deskripsi Persoalan	5**](#deskripsi-persoalan)

[**Tujuan Pembelajaran	8**](#tujuan-pembelajaran)

[**Spesifikasi Sistem	9**](#spesifikasi-sistem)

[Nginx (Reverse Proxy & Static File Server)	9](#nginx-\(reverse-proxy-&-static-file-server\))

[PHP Backend	9](#php-backend)

[Node.js Backend	10](#node.js-backend)

[React SPA (Client-Side Application)	10](#react-spa-\(client-side-application\))

[Database (MySQL/PostgreSQL)	11](#database-\(mysql/postgresql\))

[Spesifikasi Umum	11](#spesifikasi-umum)

[Tabel User (Ada tambahan Role Admin)	12](#tabel-user-\(ada-tambahan-role-admin\))

[Tabel Auctions	12](#tabel-auctions)

[Tabel Auction\_Bids	13](#tabel-auction_bids)

[Tabel Chat\_Room	13](#tabel-chat_room)

[Tabel Chat\_Messages	14](#tabel-chat_messages)

[Tabel Push\_Subscriptions	14](#tabel-push_subscriptions)

[Tabel Push\_Preferences	15](#tabel-push_preferences)

[Tabel User\_Feature\_Access	15](#tabel-user_feature_access)

[User Story Buyer	16](#user-story-buyer)

[1\. Auction	16](#auction)

[2\. Chat	16](#chat)

[3\. Push Notification	17](#push-notification)

[User Story Seller	17](#user-story-seller)

[1\. Auction Management	17](#auction-management)

[2\. Chat	17](#chat-1)

[3\. Product Management	17](#product-management)

[4\. Push Notification	18](#push-notification-1)

[User Story Admin	18](#user-story-admin)

[1\. Autentikasi dan Profil	18](#autentikasi-dan-profil)

[2\. User Management	18](#user-management)

[3\. User Feature Flags Management	18](#user-feature-flags-management)

[Spesifikasi Fitur	19](#spesifikasi-fitur)

[1\. Autentikasi pengguna	19](#autentikasi-pengguna)

[2\. Navigation bar	19](#navigation-bar)

[3\. Keamanan	20](#keamanan)

[4\. Error handling dan State Indicator	20](#error-handling-dan-state-indicator)

[5\. Responsivitas	20](#responsivitas)

[6\. Feature Flags	20](#feature-flags)

[7\. Push Notifications	21](#push-notifications)

[8\. Websocket	22](#websocket)

[9\. Pagination	22](#pagination)

[10\. Load Test	23](#load-test)

[11\. Docker	23](#docker)

[Spesifikasi Tiap Halaman	24](#spesifikasi-tiap-halaman)

[Halaman Baru (React)	24](#halaman-baru-\(react\))

[1\. Halaman Auction List  (Buyer)	24](#halaman-auction-list-\(buyer\))

[Acceptance Criteria:	24](#acceptance-criteria:)

[Things to Explore:	24](#things-to-explore:)

[2\. Halaman Auction Detail (Buyer & Seller)	25](#halaman-auction-detail-\(buyer-&-seller\))

[Acceptance Criteria:	25](#acceptance-criteria:-1)

[3\. Halaman Chat (Buyer & Seller)	26](#halaman-chat-\(buyer-&-seller\))

[Acceptance Criteria:	26](#acceptance-criteria:-2)

[Things to Explore:	27](#things-to-explore:-1)

[4\. Halaman Admin Dashboard  (Admin)	27](#halaman-admin-dashboard-\(admin\))

[Acceptance Criteria:	27](#acceptance-criteria:-3)

[5\. Halaman Admin Login (Admin)	28](#halaman-admin-login-\(admin\))

[Acceptance Criteria:	28](#acceptance-criteria:-4)

[UPDATE HALAMAN	28](#update-halaman)

[1\. Halaman Detail Produk (Buyer)	28](#halaman-detail-produk-\(buyer\))

[2\. Halaman Product Management (Seller)	28](#halaman-product-management-\(seller\))

[3\. Halaman Profile (Buyer & Seller)	28](#halaman-profile-\(buyer-&-seller\))

[**Spesifikasi Bonus	30**](#spesifikasi-bonus)

[1\. All Responsive Web Design	30](#all-responsive-web-design)

[2\. UI/UX Seperti Tokopedia	30](#ui/ux-seperti-tokopedia)

[3\. Review & Rating System	30](#review-&-rating-system)

[4\. Payment Webhook Integration	31](#payment-webhook-integration)

[5\. Google Lighthouse	32](#google-lighthouse)

[**Keyword & Tips	33**](#keyword-&-tips)

[**Lain-Lain	36**](#lain-lain)

[Daftar Pertanyaan	36](#daftar-pertanyaan)

[Deliverables	36](#deliverables)

[Pengumpulan Tugas	37](#pengumpulan-tugas)

[Pembagian Kelompok	38](#pembagian-kelompok)

[Pembagian Tugas	38](#pembagian-tugas)


# **Deskripsi Persoalan** {#deskripsi-persoalan}

# **![][image1]**

*"Nimonspedia, marketplace baru pengganti si ….. yang tidak berorientasi pada profit, tetapi pada kebahagiaan seluruh umat Nimons di bumi"*  
---

Di balik bayangan kota metropolitan yang penuh warna dan kadang-kadang sedikit kacau balau, hiduplah Gro, sang dalang genius yang kini bertekad untuk membawa inovasi digital ke dunia para Nimons. Gro, bersama dengan tangan kanannya yang setia, Kebin, Stewart, Pop, dan Toto yang lincah, selalu memiliki ide-ide besar yang bisa mengubah segalanya. Kali ini, idenya lebih besar dari sekadar mencuri bulan – ini tentang membangun sebuah *e-commerce*\!

Gro melihat potensi yang tak terbatas dalam semangat para Nimons untuk berkreasi dan bertukar barang. Dari pisang paling segar yang dipetik Pop, hingga penemuan-penemuan unik Dr. Neroifa yang kadang-kadang berfungsi, Nimons selalu memiliki sesuatu untuk ditawarkan. Namun, dunia Nimons masih sangat tradisional. Mereka masih bergantung pada pasar fisik yang ramai, di mana Kebin harus berebut tempat dengan Nimons lain untuk menjual jubah supermini, atau Stewart kesulitan menemukan gitar listrik bekas yang langka. Luiy, agen rahasia yang kini fokus pada logistik, sering kebingungan melacak pengiriman di tengah kekacauan.

Inilah mengapa Gro mencetuskan **Nimonspedia** – sebuah platform *e-commerce* ambisius yang dirancang untuk menjadi pusat perdagangan digital di seluruh dunia Nimons. Terinspirasi dari kesuksesan marketplace hijau yang telah menjadi bagian dari kehidupan sehari-hari di dunia nyata, Gro ingin menghadirkan pengalaman serupa untuk para Nimons. Bayangkan sebuah tempat di mana setiap Nimons, dari penjual pisang keliling hingga penemu gila, bisa memiliki toko digital mereka sendiri. Sebuah tempat di mana Toto bisa dengan mudah memesan mainan yang sedang tren, dan Pop bisa menemukan topi koboi baru tanpa harus tersesat di keramaian pasar.

"Kalau manusia bisa belanja dengan mudah dari toko-toko online favorit mereka," kata Gro sambil menunjuk ke layar yang menampilkan berbagai marketplace terkenal, "mengapa para Nimons tidak bisa punya 'encyclopedia' belanja mereka sendiri?" Dan lahirlah nama **Nimonspedia** – ensiklopedia belanja untuk para Nimons yang akan menjadi jembatan digital menghubungkan setiap Nimons dengan barang yang mereka butuhkan dan impian yang ingin mereka wujudkan.

Namun, membangun sebuah platform *e-commerce* yang disesuaikan dengan kebutuhan unik para Nimons, bukanlah pekerjaan mudah. Gro dan timnya telah memulai dengan visi, namun mereka membutuhkan bantuan yang cerdas, inovatif, dan bersemangat. Mereka membutuhkan para pemikir muda dengan keahlian teknologi untuk merancang, mengembangkan, dan mewujudkan **Nimonspedia** ini menjadi kenyataan.

Melihat ke luar jendela labnya yang penuh dengan cetak biru dan skema yang rumit, Gro tahu bahwa kunci kesuksesan ada di tangan generasi penerus. Dia berharap bisa bekerja sama dengan kalian untuk merancang dan mengembangkan aplikasi web yang memiliki fitur-fitur penting – mulai dari sistem toko untuk penjual, keranjang belanja yang pintar, hingga sistem pembayaran yang aman – semua yang membuat proses jual beli di **Nimonspedia** menjadi mudah dan menyenangkan.

Selama proses pengembangan, kalian akan menghadapi berbagai tantangan unik, seperti merancang antarmuka pengguna yang ramah Nimons dengan warna-warna cerah dan ikon-ikon lucu, memastikan keamanan data para Nimons (terutama resep kue pisang rahasia Pop\!), dan mengoptimalkan kinerja aplikasi agar dapat digunakan dengan lancar oleh ribuan Nimons yang antusias secara bersamaan. Dengan kerja sama dan dedikasi, kalian semua dapat membantu Gro dan para Nimons lainnya menemukan dan menawarkan produk yang mereka inginkan, mewujudkan impian belanja digital mereka, serta memperkaya kehidupan seluruh komunitas Nimons.

*“Nimonspedia, because buying bananas shouldn't be a Gru-eling task\!”*  
(Tugas ini merupakan simplifikasi dari problem di dunia nyata. Beberapa asumsi dibuat hanya untuk konteks perkuliahan ini.)

# **Tujuan Pembelajaran** {#tujuan-pembelajaran}

* Mahasiswa mampu mengintegrasikan React SPA dengan backend PHP existing  
* Mahasiswa memahami dan mengimplementasikan JWT authentication  
* Mahasiswa mampu mengimplementasikan WebSocket untuk fitur real-time  
* Mahasiswa memahami konsep Service Worker  
* Mahasiswa mampu mengimplementasikan Push Notification di browser  
* Mahasiswa mampu melakukan load testing dan optimasi kinerja  
* Mahasiswa memahami konsep reverse proxy dengan Nginx


# **Spesifikasi Sistem** {#spesifikasi-sistem}

![][image2]

*Gambaran Umum untuk Milestone 2*

Milestone 2 merupakan kelanjutan dari Milestone 1 dengan penambahan fitur real-time menggunakan WebSocket, React SPA, dan sistem administrasi. Arsitektur aplikasi akan menggunakan kombinasi PHP (legacy features), Node.js (real-time features), dan React (modern UI).

**Komponen Sistem**

### **Nginx (Reverse Proxy & Static File Server)** {#nginx-(reverse-proxy-&-static-file-server)}

* **Wajib digunakan** sebagai reverse proxy dan static file server  
* **Routing request** ke PHP atau Node.js berdasarkan path  
* **Serving static files** untuk React SPA (HTML, JS, CSS, assets)  
* **WebSocket proxy** untuk real-time communication

### **PHP Backend** {#php-backend}

* Menjalankan semua fitur dari Milestone 1  
* Menangani autentikasi buyer/seller (session-based)  
* Menyediakan **REST API** untuk React  
* Generate session untuk WebSocket authentication  
* Berkomunikasi dengan database MySQL/PostgreSQL

### **Node.js Backend** {#node.js-backend}

* **WebSocket server** untuk real-time features  
* Menangani auction logic (bidding, countdown, winner determination)  
* Menangani chat real-time  
* Menangani admin authentication (**JWT-based**)  
* Trigger push notifications  
* Enforce feature flags dan global flags  
* Membuat order otomatis saat auction selesai  
* Menyediakan **REST API** untuk admin  
* Berkomunikasi dengan database MySQL/PostgreSQL  
* **Recommended tools:**  
  * Express, Hono, atau Nest.js  
  * Socket.io

### **React SPA (Client-Side Application)** {#react-spa-(client-side-application)}

* **Berjalan di browser client** setelah di-download dari Nginx  
* Static files (HTML, JS, CSS) di-build menggunakan Vite/CRA dan di-host oleh Nginx  
* **Wajib digunakan untuk:**  
  * Chat Page  
  * Auction Page (list & detail)  
  * Admin Dashboard  
* **Komunikasi:**  
  * Dengan PHP Backend via **REST API**  
  * Dengan Node.js Backend via **WebSocket** & **REST API**  
* **State management** dengan React hooks (useState, useContext, useReducer)  
* **Recommended setup:**  
  * Vite sebagai build tool (alternatif: Create React App)  
  * React Router DOM  
  * Socket.io-client untuk WebSocket client  
  * Axios atau Fetch API untuk HTTP requests  
  * Boleh menggunakan TailwindCSS tapi tidak dengan UI library.

### **Database (MySQL/PostgreSQL)** {#database-(mysql/postgresql)}

* Shared database antara PHP dan Node.js  
* Schema dari Milestone 1 \+ tambahan untuk Milestone 2  
* Menyimpan data users, products, auctions, bids, chat messages, push subscriptions, dll.

## **Spesifikasi Umum** {#spesifikasi-umum}

Berikut ada beberapa ketentuan umum yang harus dipenuhi oleh sistem.

1. **Untuk client-side PHP**, mengikuti aturan Milestone 1: wajib menggunakan JavaScript, HTML, dan CSS secara murni tanpa framework. Untuk halaman baru (auction dan chat) **wajib menggunakan React.**   
2. Untuk *server-side*, wajib menggunakan **PHP murni** tanpa kakas apapun (seperti Laravel, Codeigniter). Akan tetapi, kalian bisa mengambil inspirasi dari struktur *project* pada Laravel dan sebagainya. Kalian harus mengimplementasikan fitur menggunakan **HTTP method** yang tepat dan sesuai *best practices*.   
3. Secara default, **tidak boleh** menggunakan library apapun selain untuk query database dan **quill.js** (untuk rich text editor). Jika ada library yang ingin digunakan, silahkan tanyakan melalui QnA untuk dipertimbangkan.  
4. Dalam melakukan request ke *server*, kalian dapat menggunakan [*basic form handling*](https://www.w3schools.com/php/php_forms.asp) ataupun AJAX, dengan **setidaknya tiga** penggunaan pada masing-masing tipe.  
5. Untuk basis data, wajib menggunakan MySQL, MariaDB, atau PostgreSQL (*Relational Database*). Tidak diperbolehkan menggunakan ORM atau sejenisnya dan **tidak boleh menyimpan *blob* atau *binary file* pada basis data**. Skema yang diberikan di bawah ini dapat dijadikan panduan **(tidak wajib sama)**. Kalian dapat menyesuaikan dan mengoptimalkan skema tersebut sesuai kebutuhan, misal jika ingin membuat *multiple image* untuk produk.

## **Tabel User (Ada tambahan Role Admin)** {#tabel-user-(ada-tambahan-role-admin)}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| user\_id | int | Primary key, auto increment |
| email | string | email address, unique |
| password | string | Hashed password |
| role | enum | “BUYER”, “SELLER”, “ADMIN” |
| name | string | Full name pengguna |
| address | string | Alamat Pengguna |
| balance | int | Default 0 (hanya berguna untuk role BUYER) |
| created\_at | datetime | Registration timestamp |
| updated\_at | datetime | Last Update timestamp |

## **Tabel Auctions** {#tabel-auctions}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| auction\_id | int | Primary key, auto increment |
| product\_id | int | Foreign key to Product |
| starting\_price | int | Harga awal lelang |
| current\_price | int | Harga bid tertinggi saat ini (default \= starting\_price) |
| min\_increment | int | Minimum kenaikan bid |
| quantity | int | Jumlah item yang dilelang (dari stock product) |
| start\_time | datetime | Waktu mulai auction |
| end\_time | datetime | Waktu selesai auction, nullable, diisi ketika *auction* sudah berakhir. |
| status | enum | "scheduled", "active", "ended", "cancelled" |
| winner\_id | int | Foreign key to User (buyer), nullable |
| created\_at | datetime | Auction creation timestamp |

## **Tabel Auction\_Bids** {#tabel-auction_bids}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| bid\_id | int | Primary key, auto increment |
| auction\_id | int | Foreign key to Auctions |
| bidder\_id | int | Foreign key to User (buyer) |
| bid\_amount | int | Jumlah bid |
| bid\_time | datetime | Waktu bid dibuat (default now) |

## **Tabel Chat\_Room** {#tabel-chat_room}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| store\_id | int | Foreign key to Store, PK |
| buyer\_id | int | Foreign key to User (buyer), PK |
| last\_message\_at | datetime | Timestamp pesan terakhir, nullable |
| created\_at | datetime | Room creation timestamp (default now) |
| updated\_at | datetime | Last update timestamp (default now) |

## **Tabel Chat\_Messages** {#tabel-chat_messages}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| message\_id | int | Primary key, auto increment |
| store\_id | int | Foreign key ke Chat\_Rooms (bagian dari composite key) |
| buyer\_id | int | Foreign key ke Chat\_Rooms (bagian dari composite key) |
| sender\_id | int | Foreign key to User |
| message\_type | enum | "text", "image", "item\_preview" |
| content | text | Message content (text atau path untuk image) |
| product\_id | int | Foreign key to Product (jika type \= item\_preview), nullable |
| is\_read | boolean | Default false |
| created\_at | datetime | Message timestamp (default now) |

## **Tabel Push\_Subscriptions** {#tabel-push_subscriptions}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| subscription\_id | int | Primary key, auto increment |
| user\_id | int | Foreign key to User |
| endpoint | text | Push service endpoint URL |
| p256dh\_key | string | Public key untuk encryption |
| auth\_key | string | Auth secret untuk encryption |
| created\_at | datetime | Subscription timestamp (default now) |

## **Tabel Push\_Preferences** {#tabel-push_preferences}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| user\_id | int | Primary key, Foreign key to User |
| chat\_enabled | boolean | Enable push untuk chat (default true) |
| auction\_enabled | boolean | Enable push untuk auction (default true) |
| order\_enabled | boolean | Enable push untuk order (default true) |
| updated\_at | datetime | Last update timestamp (default now) |

## **Tabel User\_Feature\_Access** {#tabel-user_feature_access}

| Nama | Tipe | Keterangan |
| :---: | :---: | :---: |
| **access\_id** | int | Primary key, auto increment |
| **user\_id** | int | Foreign key to User, Null apabila menandakan global |
| **feature\_name** | enum | “checkout\_enabled”, “chat\_enabled”,  “auction\_enabled” |
| **is\_enabled** | boolean | Default true |
| **reason** | text | Alasan disable feature, nullable |
| **updated\_at** | datetime | Last update timestamp (default now) |

## **User Story Buyer** {#user-story-buyer}

1. ### **Auction** {#auction}

   1. Buyer dapat melihat daftar auction yang sedang aktif dan yang akan datang (scheduled)

   2. Buyer dapat melihat detail auction dengan informasi lengkap dan countdown timer real-time

   3. Buyer dapat join auction session dan place bid

   4. Buyer melihat bid update secara real-time tanpa refresh

   5. Buyer menerima push notification saat di-outbid, menang auction, atau auction akan berakhir

2. ### **Chat** {#chat}

   1. Buyer dapat melihat daftar chat rooms dan memulai chat baru dengan store

   2. Buyer dapat mengirim message text, image attachment, dan item preview

   3. Buyer melihat message baru, typing indicator, dan read receipts secara real-time

   4. Buyer menerima push notification saat ada message baru dari seller

   5. Buyer tidak dapat send message jika feature flag disabled

3. ### **Push Notification** {#push-notification}

   1. Buyer dapat mengatur preferensi push notification per-category (chat, auction, order) di Profile

## **User Story Seller** {#user-story-seller}

1. ### **Auction Management** {#auction-management}

   1. Seller dapat membuat auction dari produk yang sudah ada dengan input quantity, starting price, min increment, dan end time

   2. Seller hanya dapat memiliki 1 auction aktif dalam satu waktu

   3. Seller dapat melihat auction yang sedang berjalan dengan bid history dan countdown timer real-time

   4. Seller dapat cancel auction sebelum ada bid

   5. Saat auction berakhir dengan winner, order otomatis dibuat dengan status "approved"

2. ### **Chat**  {#chat-1}

   1. Seller dapat melihat daftar chat rooms dengan buyers

   2. Seller dapat mengirim message text, image attachment, dan item preview

   3. Seller melihat message baru, typing indicator, dan read receipts secara real-time

   4. Seller menerima push notification saat ada message baru dari buyer

   5. Seller tidak dapat send message jika feature flag disabled

3. ### **Product Management** {#product-management}

   1. Seller dapat melihat badge "DALAM LELANG" pada produk yang sedang dilelang

   2. Seller tidak dapat edit/delete produk yang sedang dilelang

   3. Seller dapat membuat auction dari produk via tombol "Jadikan Lelang"

4. ### **Push Notification** {#push-notification-1}

   1. Seller dapat mengatur preferensi push notification per-category (chat, auction, order) di Profile

## **User Story Admin** {#user-story-admin}

1. ### **Autentikasi dan Profil** {#autentikasi-dan-profil}

   1. Admin dapat login menggunakan email dan password via [Admin Dashboard](#halaman-admin-dashboard-\(admin\)) 

   2. Admin login menggunakan JWT authentication (berbeda dari buyer/seller)

   3. JWT disimpan di localStorage dan valid selama 1 jam (ketika demo)

   4. Admin dapat logout dari sistem

2. ### **User Management** {#user-management}

   1. Admin dapat melihat daftar semua users (buyer dan seller)

   2. Admin dapat search user berdasarkan nama atau email

   3. Admin dapat filter user berdasarkan role (buyer/seller)

3. ### **User Feature Flags Management** {#user-feature-flags-management}

   1. Admin dapat melihat feature flags untuk user tertentu

   2. Admin dapat enable/disable feature flags untuk user tertentu

   3. Admin harus memberikan reason saat disable feature

   4. User yang di-disable akan melihat reason saat mencoba menggunakan feature

   5. Admin dapat re-enable feature kapan saja

4. **Global Feature Flags Management**

   1. Admin dapat enable/disable global feature flags

   

   

   

 


## **Spesifikasi Fitur** {#spesifikasi-fitur}

Berikut ada beberapa ketentuan terkait fitur-fitur apa saja yang ada di dalam sistem. Spesifikasi dari Milestone 1 tetap berlaku.

1. ### **Autentikasi pengguna** {#autentikasi-pengguna}

   * Admin Authentication

     Admin menggunakan sistem autentikasi yang berbeda:

1. Login melalui Admin Dashboard (React)  
2. Menggunakan JWT (JSON Web Token) yang di-generate oleh Node.js  
3. JWT disimpan di localStorage browser  
4. Setiap request ke admin endpoints harus include JWT di header  
5. Jika JWT expired atau invalid, redirect ke halaman login admin  
   * WebSocket Authentication

     Untuk koneksi WebSocket (Chat & Auction):

1. Menggunakan PHP session cookie yang sudah ada  
2. Browser otomatis mengirim session cookie saat WebSocket handshake  
3. Node.js verify session dengan query ke database atau Redis  
4. Jika session valid, connection accepted dengan metadata user (user\_id, role)  
5. Jika session invalid, connection rejected dengan error 401

2. ### **Navigation bar** {#navigation-bar}

   Berikut merupakan tambahan dari hal yang perlu ada di *Navigation Bar*

   * *Buyer (sudah login):*  
     * Link "Lelang" (link ke Auction Page Buyer)   
     * Link "Chat" (link ke Chat Page Buyer)   
   * Seller (sudah login):  
     * "Lelang" (link ke Auction Page Seller)  
     * "Chat" (link ke Chat Page Seller)

3. ### **Keamanan** {#keamanan}

   * WebSocket connections harus ter-autentikasi (verify session/JWT)

   * Feature flags harus di-enforce di server-side (PHP & Node.js), bukan hanya UI

   * Push notification payload harus di-encrypt (handled by Web Push API)

   * Admin endpoints harus protected dengan JWT verification

   * XSS prevention untuk chat messages (sanitize input, escape output)

4. ### **Error handling dan State Indicator** {#error-handling-dan-state-indicator}

   Implementasikan beberapa hal berikut untuk page-page baru kalian:

1. Loading states untuk async operations (skeleton screens, spinners)  
2. Error boundaries untuk handle React errors  
3. Toast notifications untuk success/error messages  
4. WebSocket connection status indicator  
5. Optimistic UI updates dengan rollback jika error

5. ### **Responsivitas** {#responsivitas}

   Implementasikan minimal [Halaman Chat](#halaman-chat-\(buyer-&-seller\)) yang **responsif** (minimal untuk ukuran 1280 x 768 dan 400 x 800). Artinya, tampilan mungkin berubah menyesuaikan ukuran layar.

6. ### **Feature Flags** {#feature-flags}

   Feature flags memungkinkan admin untuk enable/disable fitur tertentu untuk user atau globally. Untuk fitur yang di *disable* diharapkan dihapus dari *navbar*.

   Buatlah sebuah halaman *disabled state* yang menjadi tempat *default* ketika ada pengguna yang mencoba untuk mengakses halaman yang sedang tidak tersedia baginya. Tampilkan pesan alasan dimatikannya fitur tertentu kepada pengguna (Mainenance jika fitur global, alasan spesifik jika untuknya). 

   

   * User-Specific Feature Flags

     Disable feature untuk user tertentu dengan reason. 

   * Global Feature Flags  
     Disable feature untuk semua user (maintenance mode).

   3 Flag yang dapat dinyalakan/matikan:

1. auction\_enabled

2. chat\_enabled

3. Checkout\_enabled (Disable dari navbar dan juga functionality untuk add to cart)

   

7. ### **Push Notifications** {#push-notifications}

   Push notification adalah cara yang bagus untuk membuat pengguna tetap terlibat dengan aplikasi. Server dapat mengirimkan push notification ke client bahkan saat client tidak aktif.

   Push notification di aplikasi web melibatkan kombinasi dari browser APIs, service worker, dan server yang dapat mengirim pesan. Jika browser sedang offline, pesan akan di-queue (diantrikan) hingga browser online. Pengguna dapat memilih untuk menerima notifikasi ini dari situs web.

   **Use Case Notifikasi**

1. **Chat Notification**

   Saat pengguna menerima pesan dari pengguna lain, maka notifikasi harus dimunculkan dengan isi notifikasi adalah pengguna lain yang mengirim dan pesan yang dikirim. Saat pengguna click notifikasi, maka akan langsung di-redirect ke chat tersebut.

   **NOTE:** Pastikan notifikasi hanya dimunculkan pada user yang bersangkutan.

2. **Auction Notification**

   Notifikasi untuk event auction:

1. Outbid Notification  
2. Win Auction Notification  
3. Ending Soon Notification  
3. **Order Notification**

   Saat order status berubah (approved, rejected, on\_delivery, received), notifikasi harus dimunculkan kepada buyer atau seller yang bersangkutan.

   **Referensi**

   Berikut adalah beberapa referensi terkait Implementasi Push Notification:

1. [PushSubscription \- Web APIs | MDN](https://developer.mozilla.org/en-US/docs/Web/API/PushSubscription)  
2. [Push API \- Web APIs | MDN](https://developer.mozilla.org/en-US/docs/Web/API/Push_API)  
3. [Push Notification in React and Next.js app using Node.js | by Reetesh Kumar | Medium](https://medium.com/@reetesh043/push-notification-in-react-and-next-js-app-using-node-js-4e7265d5fd42)

8. ### **Websocket** {#websocket}

   WebSocket digunakan untuk komunikasi real-time di Chat dan Auction.

   * WebSocket Server (Node.js)

     * Menggunakan Socket.io atau ws library

     * Handle connection authentication (verify PHP session)

     * Handle events: connect, disconnect, error

     * Broadcast updates ke clients yang relevant

     * Implement heartbeat/ping-pong untuk keep-alive

   * WebSocket Client (React)

     * Connect ke WebSocket server dengan session cookie

     * Auto-reconnect pada disconnect

     * Emit events ke server (send message, place bid)

     * Listen events dari server (new message, bid update)

9. ### **Pagination** {#pagination}

   Ketentuan Pagination sama seperti Milestone 1\. Untuk memudahkan, tidak terdapat ketentuan mengenai berapa jumlah halaman yang menggunakan *infinite scroll* dan juga *server side pagination*. Silakan implementasikan yang lebih sesuai dengan preferensi kalian. Gunakan *Cursor Based Pagination* untuk memastikan performa yang lebih baik pada data yang relatif sering untuk berubah (minimal 1).

10. ### **Load Test** {#load-test}

    Load testing adalah proses menguji performa aplikasi dengan memberikan beban yang tinggi untuk mengukur response time dan kemampuan sistem menangani concurrent requests. Pada tugas besar ini, load testing akan dilakukan untuk 4 endpoint GET products dengan skenario berbeda.

1. **Get All Products**  
2. **Get Products with Range**  
3. **Get Products with Filter**  
4. **Get Products with Search**

   Mekanisme lengkap untuk *load test* akan di rilis dalam beberapa hari ke depan.

11. ### **Docker** {#docker}

    Pada template dari repository yang ada di Github Classroom, sudah terdapat Dockerfile dan docker-compose.yml yang belum dapat dijalankan. Silahkan diimplementasikan sehingga docker dapat dijalankan pada saat demo. Pastikan aplikasi dapat berjalan tanpa kakas apapun selain docker. Kalian juga boleh menggunakan docker untuk development, tetapi tidak diwajibkan dan bukan bagian dari penilaian. Beberapa hal yang direkomendasikan untuk ada di dalam docker adalah:

1. nginx service (reverse proxy)  
2. php service  
3. node service  
4. db service  
5. redis service (opsional, untuk session sharing)   
 


## **Spesifikasi Tiap Halaman** {#spesifikasi-tiap-halaman}

Spesifikasi disini bersifat sebagai *guide* dari halaman yang perlu dibuat. Kalian dibebaskan untuk menyesuaikan tampilan dari halaman yang ada, selama seluruh **Acceptance Criteria** dipenuhi. Perhatikan pula *Things to Explore* yang mungkin berguna untuk membantu kalian membuat halaman yang baik (atau ketika demo).  

## **Halaman Baru (React)** {#halaman-baru-(react)}

1. ### **Halaman Auction List  (Buyer)** {#halaman-auction-list-(buyer)}

   Halaman yang menampilkan daftar auction yang tersedia, baik yang sedang aktif maupun yang akan datang (scheduled). Tampilan dibebaskan formatnya.

   #### **Acceptance Criteria:** {#acceptance-criteria:}

* Terdapat tab/section untuk "Lelang Aktif" dan "Lelang Akan Datang"  
* Countdown timer update setiap detik tanpa refresh (client-side) di setiap produk untuk menunjukkan berapa lama lagi lelang mereka akan dibuka / ditutup.  
* Terdapat pagination  
* Terdapat search berdasarkan toko dan nama produk (tidak perlu filter) dengan debounce.  
* Setiap Card Auction setidaknya mengandung  product image, nama produk, current bid/starting price, countdown timer (aktif) atau waktu mulai (scheduled), jumlah bidders  
* Apabila lelang  baru dimulai ketika pengguna sudah masuk di satu halaman, maka UI akan otomatis berubah tanpa perlu refresh.  
* Card Auction akan redirect ke [halaman Auction Detail](#halaman-auction-detail-\(buyer-&-seller\)) 

#### 	**Things to Explore:** {#things-to-explore:}

1. WebSocket connection management dan auto-reconnect  
2. Real-time countdown timer dengan setInterval  
3. Optimistic UI updates 

### **![][image3]**

Contoh Countdown yang menempel ke lelang tertentu.

2. ### **Halaman Auction Detail (Buyer & Seller)** {#halaman-auction-detail-(buyer-&-seller)}

   Halaman detail untuk satu auction spesifik dengan fitur real-time bidding. Lelang dapat berhenti dalam 2 kondisi utama:

1. Tidak terdapat bid yang lebih tinggi dalam waktu 15 detik setelah bid terakhir masuk ke sistem (tampilkan counter mundur).  
2. Penjual menghentikan (bukan cancel), lelang dengan sendirinya.  
   Initial countdown dihitung dari server timestamp sebagai source of truth. Countdown berjalan di client-side dengan update setiap detik. WebSocket broadcast dilakukan saat ada bid baru untuk recalculate countdown (kembali menjadi 15 detik). Auto-sync dengan server dilakukan setiap 30 detik untuk koreksi drift. Countdown stop di 0 akan trigger auction end logic

   Ketika pembeli melakukan *bid*, *balance* mereka akan  langsung berkurang, tetapi akan kembali apabila mereka bid mereka dikalahkan. Ketika sudah terdapat pemenang, akan langsung terbentuk order dengan status ‘approved’ dan penjual hanya perlu untuk menentukan tanggal pengirimannya. Pastikan integritas data tetap terjaga di kondisi ini.

   Seller juga bisa mengakses halaman ini, tetapi tidak dapat melakukan *bidding*. Mereka hanya bisa melihat kondisi lelang sekarang serta dapat menghentikan lelang.

   #### **Acceptance Criteria:** {#acceptance-criteria:-1}

* Ada Section product information: large image, nama produk, deskripsi lengkap (rich text), quantity yang dilelang, store name (clickable ke store detail)  
* Section auction information: starting price, current highest bid (real-time), minimum increment, countdown timer (update setiap detik), waktu mulai & berakhir  
* Section bid input (buyer only): input bid amount dengan validation real-time, display minimum bid requirement, display user balance, button "Place Bid" (disabled jika insufficient balance atau invalid input)  
* Section bid history: tabel dengan kolom (Bidder name (boleh anonim)/Anda, Bid amount, Time), real-time update, highlight bid dari user sendiri, show latest 10 bids dengan button "Load More", display total bidders count  
* Seller view: tidak bisa bid, button "Cancel Lelang" (hanya jika belum ada bid), atau “Hentikan Lelang” (jika sudah ada bid). Confirmation modal untuk cancel.  
* Status handling berbeda untuk SCHEDULED (show countdown to start, disable bid), AKTIF (enable bid), BERAKHIR (show winner info), CANCELLED (show reason)  
* Validation: bid amount \>= current\_price \+ min\_increment, balance \>= bid amount, auction status \= AKTIF


3. ### **Halaman Chat (Buyer & Seller)** {#halaman-chat-(buyer-&-seller)}

   Halaman chat yang menampilkan list chat rooms (sidebar) dan chat room interface (main panel) dalam satu halaman.

#### **Acceptance Criteria:** {#acceptance-criteria:-2}

**Sidebar (Chat List):**

* Tampilkan semua chat rooms user dengan search box di atas  
* Setiap room card menampilkan: store logo & name (buyer) atau buyer name (seller), last message preview (truncate 50 chars), timestamp (format: "5 menit lalu", "Kemarin", "12 Jan"), unread badge count  
* Sort by last\_message\_at (newest first)  
* Search by store/buyer name (debounce 300ms)  
* Empty state: "Belum ada percakapan" dengan button "Mulai Chat" (buyer only)  
* Button "Chat Baru" (buyer) → modal dengan list stores untuk memulai chat  
* Highlight active room  
* Real-time update: new message → update preview & move to top, update unread count

  **Main Panel (Chat Room):**

* Header menampilkan logo & nama toko (pembeli) atau nama pembeli (penjual).  
* Pesan ditampilkan urut dari yang paling lama ke yang terbaru.  
* Tampilan otomatis scroll ke bawah ketika ada pesan baru.  
* Bubble pesan berbeda: pesan sendiri di kanan (biru), pesan lawan bicara di kiri (abu-abu).  
* Setiap pesan menampilkan timestamp.  
* Status pesan memakai ikon centang untuk terkirim, diterima, dan dibaca (format dibebaskan)  
* Indikator mengetik muncul sebagai “\[Nama\] sedang mengetik…” selama 3 detik setelah aktivitas mengetik terakhir.  
* Saat membuka chat, sistem memuat 50 pesan terakhir.  
* Saat scroll ke atas, sistem memuat 50 pesan tambahan yang lebih lama.  
* Menampilkan loading skeleton saat pesan sedang dimuat.

#### 	**Things to Explore:** {#things-to-explore:-1}

* Typing indicator

### 

4. ### **Halaman Admin Dashboard  (Admin)** {#halaman-admin-dashboard-(admin)}

   Halaman dashboard admin dengan semua fitur dalam satu halaman. Halaman ini berisi daftar user beserta dengan sebuah search bar. Untuk masing-masing pengguna, admin dapat mengatur feature flags secara individual. Terdapat pula sebuah section untuk menyalakan/mematikan Global Feature Flags.

#### **Acceptance Criteria:** {#acceptance-criteria:-3}

* Redirect ke login jika JWT tidak valid  
* Header dengan info admin, dan tombol logout  
* Search bar untuk cari user by nama/email (debounce 300ms)  
* Tabel user: ID, Nama, Email, Role, Balance, Tanggal Daftar, button "Kelola Flags"  
* Pagination  
* Click "Kelola Flags" → expand form atau modal dengan 3 checkboxes (Checkout, Chat, Auction)  
* Jika uncheck flag → textarea "Alasan" (required, min 10 char)  
* Tampilkan current status flags (highlight merah jika disabled)  
* Section Global Flags dengan warning banner dan 3 toggle: Auction Enabled, Chat Enabled, Checkout Enabled  
* Jika toggle off → textarea "Alasan" (required, min 20 char)  
* Tampilkan status global flags dengan warna (hijau/merah)  
* Button "Simpan" dengan confirmation modal untuk global flags  
* Toast notification success/error  
* Loading state dan empty state

5. ### **Halaman Admin Login (Admin)** {#halaman-admin-login-(admin)}

   Halaman login khusus untuk admin dengan JWT authentication. Tampilan dibebaskan, selama memenuhi ketentuan dari M1. 

   #### **Acceptance Criteria:** {#acceptance-criteria:-4}

   Sama dengan Halaman Login di M1. Untuk akun Admin, silahkan HARDCODE di database. 

## **UPDATE HALAMAN** {#update-halaman}

1. ### **Halaman Detail Produk (Buyer)** {#halaman-detail-produk-(buyer)}

   Tambahkan tombol “Start Chat” ke toko terkait. Serta “Pergi ke Lelang” apabila barang terkait memiliki sesi lelang yang *available*. 

2. ### **Halaman Product Management (Seller)** {#halaman-product-management-(seller)}

   Tambahkan opsi untuk memulai lelang. Kemudian munculkan sebuah popup / halaman baru untuk memasukkan informasi lelang, yaitu:

1. Jam mulai lelang  
2. Kuantitas barang yang ingin di lelang  
3. Minimum increment ( jumlah perubahan minimal dari bid terakhir)  
4. Starting price  
   Berikan pula opsi untuk melihat lelang / hasil lelang kepada barang-barang yang terdaftar di lelang tertentu.

3. ### **Halaman Profile (Buyer & Seller)** {#halaman-profile-(buyer-&-seller)}

   Tambahkan Section "Pengaturan Notifikasi" dengan 3 checkboxes:

1. Notifikasi Chat   
2. Notifikasi Lelang  
3. Notifikasi Pesanan

# **Spesifikasi Bonus** {#spesifikasi-bonus}

*Catatan: Kerjakan dahulu spesifikasi wajib sebelum mengerjakan bonus.*

1. ## ***All Responsive Web Design*** {#all-responsive-web-design}

   Semua tampilan dibuat **responsif** (minimal untuk ukuran 1280 x 768 dan 400 x 800). Artinya, tampilan mungkin berubah menyesuaikan ukuran layar. Hint: gunakan CSS @media rule, lebih lanjut: [https://www.w3schools.com/css/css\_rwd\_mediaqueries.asp](https://www.w3schools.com/css/css_rwd_mediaqueries.asp).

   

2. ## **UI/UX Seperti Tokopedia** {#ui/ux-seperti-tokopedia}

   Membuat UI/UX yang serupa dengan tampilan website Tokopedia, dengan desain yang konsisten dan responsif untuk setiap halaman. Siapa tahu nanti kalian bisa dapat pekerjaan di Tokopedia. Kalian dapat menyesuaikan dengan fitur yang ada pada spesifikasi ini. 

3. ## ***Review & Rating System*** {#review-&-rating-system}

   Fitur *review* dan *rating* untuk produk setelah order diterima. Fitur ini juga memberikan kewenangan bagi admin untuk melakukan modifikasi secara khusus seperti yang dijelaskan pada ketentuan nomor 5\.

   **Ketentuan:**

1. Buyer dapat memberikan review setelah order status \= "received"  
2. Review mencakup: rating (1-5 stars), text review (max 500 char), photo review (optional, max 3 images)  
3. Menampilkan ***average rating*** dan ***review count*** di [product detail](#halaman-detail-produk-\(buyer\))  
4. Menampilkan ***latest reviews*** di [product detail](#halaman-detail-produk-\(buyer\)) ([pagination](#pagination))  
5. Admin dapat me-moderasi *reviews*: hide inappropriate reviews, respond to reviews.  
6. Seller dapat respond to reviews (one reply per review)

   

4. ## **Payment Webhook Integration** {#payment-webhook-integration}

   Integrasi dengan payment gateway untuk menerima notifikasi status pembayaran secara real-time via webhook.

   Ketentuan:

1. Integrasi dengan payment provider (pilih salah satu):  
   1. [Midtrans (Sandbox/Development mode)](https://docs.midtrans.com/docs/testing-payment-on-sandbox)  
   2. Xendit (Test mode)  
   3. Mock payment gateway (self-implemented)  
2. Buyer dapat top-up balance atau pay order via payment gateway  
3. Webhook endpoint untuk menerima notification dari payment provider  
4. Update balance/order status otomatis setelah payment confirmed  
5. Handle berbagai payment status: pending, success, failed, expired  
   Flow:

1. User klik "Top-up Balance" atau "Bayar Order"  
2. Redirect ke payment gateway page (Midtrans/Xendit)  
3. User complete payment  
4. Payment gateway kirim webhook ke /api/node/webhook/payment  
5. Verify webhook signature  
6. Update balance/order status di database  
7. Send push notification ke user

	

	PERLU DIPERHATIKAN:

- **IDEMPOTENCY**. Pastikan update database tidak double jika webhook dikirim lebih dari sekali. *Payment gateway* mungkin saja *retry*.

	

*Notes:* Eksplor pula secara mandiri, baik langkah-langkah yang perlu dilakukan untuk mencegah *security concern* yang mungkin terjadi, ataupun *best practice* dalam melakukan *payment webhook integration* ini.

5. ## **Google Lighthouse** {#google-lighthouse}

   Google Lighthouse adalah alat otomatis *open-source* untuk meningkatkan kualitas halaman web. Lighthouse dipakai sebagai alat pengukuran dan audit untuk performance kualitas website, aksesibilitas, aplikasi web progresif, dan banyak lagi. Tugas kalian adalah melakukan pengecekan skor di Lighthouse untuk seluruh halaman dan pastikan bahwa skor untuk ***best practices*****, aksesibilitas** yang didapatkan memiliki **nilai di atas 90** dan ***performance*** yang didapatkan memiliki **nilai di atas 80**. Jika pada saat pertama kali pengukuran skor masih kurang, tetap *capture* dan jelaskan perubahan apa yang kalian lakukan untuk mencapai nilai yang lebih baik. Lampirkan bukti tangkapan layar pada README.

## 

## 

# **Keyword & Tips** {#keyword-&-tips}

Untuk meringankan beban tugas ini, ada beberapa *keyword* yang bisa kalian cari untuk menyelesaikan tugas ini.

* **HTTP & API:** GET, POST, PUT, DELETE, REST API, JSON, AJAX, Fetch API, WebSocket, Socket.io, CORS, JWT

* **CSS & Styling:** margin, padding, flex, grid, Tailwind CSS, media queries, transitions

* **JavaScript & React:** useState, useEffect, useContext, React Router, addEventListener, fetch, async/await, map

* **PHP:** PDO, $\_SESSION, $\_POST, $\_GET, json\_encode, json\_decode, session\_start, move\_uploaded\_file

* **Node.js:** Express.js, middleware, Socket.io, rooms, emit, broadcast, jsonwebtoken, bcrypt, web-push

* **SQL:** SELECT, INSERT, UPDATE, DELETE, JOIN, WHERE, ORDER BY, LIMIT, INDEX, TRANSACTION

* **Docker:** Dockerfile, Docker Compose, services, volumes, networks, environment variables

* **Nginx:** proxy\_pass, location, WebSocket proxy, static files, reverse proxy

* **Web APIs:** Notification API, pushManager, Service Worker, localStorage, WebSocket AP


Berikut adalah *tips* dari asisten tercinta.

* Pisahkan React components ke folder terpisah (components/, pages/, layouts/) dan buat ***reusable components*** seperti Button, Modal, dan Card untuk kemudahan maintenance. Gunakan ***custom hooks*** untuk extract logic yang sering dipakai seperti *useWebSocket* atau *useAuth*.

* Untuk Node.js backend, pisahkan *routes*, *controllers*, dan *services* agar kode menjadi lebih modular. Gunakan ***.env*** file untuk menyimpan *credentials* seperti *JWT secret*, *VAPID keys*, dan *database credentials*. **JANGAN PERNAH** commit file .env ke git.

* Selalu ***cleanup side effects*** di ***useEffect*** seperti *disconnect WebSocket* dan *clear intervals* untuk mencegah [***memory leaks***](https://medium.com/@90mandalchandan/understanding-and-managing-memory-leaks-in-react-applications-bcfcc353e7a5)**.** Berikan *ke8y* yang unik saat map array di React, jangan gunakan index sebagai key ([***reference***](https://medium.com/devmap/%EF%B8%8Fstop-using-index-as-a-key-in-react-heres-why-it-s-breaking-your-ui-8d6b08bbbcb4)).

* Untuk WebSocket, *verify session* atau JWT di setiap connection dan gunakan rooms untuk group connections seperti chat rooms atau auction sessions. **Handle disconnect/reconnect dengan baik** dan **implement auto-reconnect** di client-side.

* Buat ***indexes*** di database untuk columns yang sering di-query seperti foreign keys dan search fields. Gunakan prepared statements untuk prevent SQL injection dan gunakan ***transactions*** untuk *operations* yang harus ***atomic*** seperti deduct balance \+ create order.

* Dalam menggunakan Docker, pahami dulu perbedaan ***docker image*** dan ***docker container***, serta cara kerja ***port forwarding***, ***volume***, dan ***network***. Gunakan .dockerignore untuk exclude *node\_modules* dan gunakan named volumes untuk data persistence seperti database data.

* Untuk Nginx, pahami cara ***konfigurasi reverse proxy*** dengan *proxy\_pass* dan cara setup WebSocket proxy dengan proxy\_http\_version, Upgrade, dan Connection headers. Pisahkan routing untuk PHP, Node.js API, dan React static files.

* **Selalu validate dan sanitize input di server-side**, jangan hanya di client-side. Gunakan bcrypt untuk hash password, set expiration time untuk JWT, dan enforce feature flags di backend bukan hanya di UI.

* Implement **debouncing** untuk search input dan typing indicator (300-500ms), gunakan **pagination** untuk list data, dan optimize images dengan **compression** dan ***lazy loading***. Minimize re-renders di React dengan ***React.memo***, ***useMemo***, dan ***useCallback***.

* Test WebSocket dan Push Notification di **BERBAGAI *browsers*** (Chrome, Firefox, Safari) karena implementasinya bisa berbeda. Gunakan ***Browser DevTools Network tab*** untuk debug WebSocket messages dan API calls.

* **JANGAN COMMIT node\_modules, vendor folders, atau .env ke git.**


# 

# **Lain-Lain** {#lain-lain}

## **Daftar Pertanyaan** {#daftar-pertanyaan}

Jika masih ada pertanyaan mengenai spesifikasi tugas, dapat dilakukan melalui [QnA](https://docs.google.com/spreadsheets/d/1uVJEo9Rf3T5eLbct_6PzIy-ozQBkNCIMvW_GerTxo28/edit?usp=sharing) berikut.

Pastikan **sudah membaca spesifikasi sepenuhnya hingga akhir** dan tidak ada pertanyaan yang berulang.

## **Deliverables** {#deliverables}

Berikut adalah hal yang harus diperhatikan untuk pengumpulan tugas ini:

1. Silahkan lakukan perubahan di *repository* yang telah kalian buat bersama tim sebelumnya. Kalian diperbolehkan untuk melakukan perubahan atas M1, tetapi hal tersebut tidak akan merubah penilaian dari M1. Namun hal tersebut dapat membantu kalian untuk mengerjakan M2.

2. Hal-hal yang harus diperhatikan.

   1. Silakan *commit* pada *repository* kalian yang dibuat otomatis..

   2. Lakukan beberapa *commit* dengan pesan yang bermakna, contoh: “add register form”, “fix logout bug”, jangan seperti “final”, “benerin dikit”, “fix bug”.

   3. Disarankan untuk tidak melakukan *commit* dengan perubahan yang besar karena akan mempengaruhi penilaian (contoh: hanya melakukan satu *commit* kemudian dikumpulkan).

   4. *Commit* dari setiap anggota tim akan mempengaruhi penilaian.  
      Jadi, setiap anggota tim harus melakukan commit yang berpengaruh terhadap proses pembuatan aplikasi.

   5. Sebagai panduan, kalian bisa mengikuti [*semantic commit*](https://gist.github.com/joshbuchea/6f47e86d2510bce28f8e7f42ae84c716).

3. Buatlah berkas **README** yang berisi:

   1. Deskripsi aplikasi web

   2. Daftar *requirement*

   3. Cara instalasi

   4. Cara menjalankan *server*

   5. Tangkapan layar tampilan aplikasi (tidak perlu semua kasus, minimal 1 per halaman), dan 

   6. Penjelasan mengenai pembagian tugas masing-masing anggota (lihat formatnya pada bagian pembagian tugas).

## **Pengumpulan Tugas** {#pengumpulan-tugas}

* Tenggat waktu tugas adalah pada hari **9 Desember 2025 pukul 22.10 WIB**.

* Tahap pengumpulan adalah sebagai berikut.

  1. Buat *release* dengan format **v2.x** pada Github dan judul bebas tetapi bermakna.  
     *X adalah adalah nomor yang dimulai dari 1*.

  2. Apabila kalian ingin merevisi tugas, buat *release* dengan penambahan angka sebelumnya.  
     Contoh, kelompok kalian sudah merilis v2.1, tetapi ternyata ada revisi sedikit, silakan buat rilis v2.2. **Tetap gunakan major version 2 yaitu v2.x untuk milestone 1 ini.**  
     Tugas yang dinilai adalah *release* versi terakhir.

  3. Waktu pengumpulan tugas yang dilihat adalah **waktu *release* *version* terakhir ke *server*  Github** terakhir.  
     Akan ada pengurangan terhadap *release* *version* yang melebihi waktu tenggat waktu tugas.

## **Pembagian Kelompok** {#pembagian-kelompok}

Kelompok yang digunakan tetap sama seperti pada Milestone 1\.

## 

## **Pembagian Tugas** {#pembagian-tugas}

Setiap anggota kelompok **diwajibkan** untuk mengerjakan bagian *server-side* (PHP / Node) dan *client-side* (React), dengan harapan kalian bisa mencoba mempelajari semua bagian dan cara kerjanya.

Server-side

Login : 13522xxx, 13522xxx

Register : 13522xxx

(Lanjutkan …)

Client-side

Login : 13522xxx, 13522xxx

Register : 13522xxx

(Lanjutkan…)