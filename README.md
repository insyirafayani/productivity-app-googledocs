# 📄 Productivity Docs - Editor Kolaborasi Real-Time

Aplikasi editor dokumen kolaboratif real-time yang terinspirasi dari Google Docs.  
Dibangun menggunakan Laravel, Node.js, Socket.IO, Quill.js, dan MySQL.

---

## 🚀 Fitur Utama

✨ Edit dokumen secara real-time (multi user)  
👥 Menampilkan user yang sedang online  
💬 Sistem komentar pada dokumen  
🕒 Riwayat versi dokumen (version history)  
🔗 Link share dokumen  
⌨️ Indikator sedang mengetik (typing indicator)  
💾 Auto-save ke database  
🎨 Editor teks kaya fitur (Quill.js)  
📡 Sinkronisasi realtime menggunakan WebSocket (Socket.IO)

---

## 🛠 Teknologi yang Digunakan

### Backend
- Laravel (PHP Framework)
- Node.js
- Express.js
- Socket.IO
- MySQL

### Frontend
- Blade Template (Laravel)
- Quill.js
- Vite
- Socket.IO Client
- TailwindCSS

---

## 📁 Struktur Project

productivity-docs/
├── app/ # Backend Laravel
├── database/ # Migration & Seeder
├── realtime-server/ # Server Socket.IO (Realtime)
│ └── server.js
├── resources/views/ # Tampilan Blade
│ └── documents/
│ └── editor.blade.php
├── routes/web.php
└── vite.config.js

---

## 📡 Sistem Real-Time

Project ini menggunakan server Socket.IO terpisah untuk fitur realtime.

Lokasi server:
realtime-server/server.js

### Menjalankan server realtime:
```bash
node realtime-server/server.js

Default port:
http://localhost:3001

🔄 Cara Kerja Aplikasi
User membuka dokumen
User masuk ke room berdasarkan ID dokumen
Setiap perubahan dikirim secara real-time ke user lain
Perubahan otomatis disimpan ke database
Status online dan aktivitas user diperbarui secara langsung
💾 Fitur Database
Penyimpanan dokumen
Sistem komentar
Riwayat perubahan dokumen
Sistem kolaborator
🧪 Cara Instalasi
git clone https://github.com/username/productivity-docs.git
cd productivity-docs
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
▶️ Menjalankan Project
Jalankan Laravel
php artisan serve
Jalankan Frontend
npm run dev
Jalankan Server Realtime
node realtime-server/server.js
🌟 Keunggulan Project
Mirip Google Docs (real-time editing)
Arsitektur realtime menggunakan WebSocket
Pemisahan backend Laravel & Node.js
Sistem kolaborasi multi-user

👨‍💻 Pembuat

Dibuat oleh: Insyira Fayani A3