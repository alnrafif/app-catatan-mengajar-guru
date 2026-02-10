# 📚 Aplikasi Catatan Mengajar Guru

Aplikasi manajemen kegiatan mengajar yang modern dan komprehensif untuk membantu guru dalam mencatat dan mengelola aktivitas pembelajaran sehari-hari.

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11%2B-red" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-blue" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0%2B-green" alt="MySQL">
  <img src="https://img.shields.io/badge/Tailwind-3.x-38B2AC" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/License-MIT-yellow" alt="License">
</p>

## 📸 Screenshots

### Dashboard Admin
![Dashboard Guru](screenshots/dashboard-guru.png)
Tampilan utama dashboard Admin dengan jadwal mengajar hari ini dan statistik kegiatan.

### Form Kegiatan Mengajar
![Form Kegiatan](screenshots/form-kegiatan.png)
Form input kegiatan mengajar dengan desain premium dan user-friendly.

### Detail Kegiatan
![Detail Kegiatan](screenshots/detail-kegiatan.png)
Tampilan detail kegiatan dengan layout yang elegan.

### Pengaturan Aplikasi
![Pengaturan](screenshots/pengaturan.png)
Halaman pengaturan dengan berbagai opsi kustomisasi tampilan.

### Theme Settings
![Theme Settings](screenshots/theme-settings.png)
Pengaturan tema dengan dark/light mode dan kustomisasi warna.

## ✨ Fitur-Fitur

### 🎯 Fitur Utama

#### **Manajemen Kegiatan Mengajar**
- ✅ **Input Kegiatan** - Form lengkap untuk mencatat kegiatan harian
- ✅ **Edit Kegiatan** - Edit data kegiatan dengan validasi role-based
- ✅ **Detail Kegiatan** - Tampilan detail dengan desain premium
- ✅ **Riwayat Kegiatan** - Lihat semua kegiatan yang pernah dibuat
- ✅ **Status Tracking** - Pantau status kehadiran dan penyelesaian

#### **Manajemen Jadwal**
- ✅ **Jadwal Hari Ini** - Tampilkan jadwal mengajar untuk hari ini
- ✅ **Integrasi Kelas** - Hubungkan kegiatan dengan kelas tertentu
- ✅ **Integrasi Mata Pelajaran** - Kaitkan dengan mata pelajaran yang diajar
- ✅ **Time Tracking** - Pencatatan waktu mulai dan selesai

#### **Sistem Manajemen**
- ✅ **Multi-Role** - Support Admin dan Guru dengan hak akses berbeda
- ✅ **Authentikasi** - Login system yang aman
- ✅ **Session Management** - Manajemen session user
- ✅ **Data Validation** - Validasi input yang robust

### 🎨 Fitur Tampilan & Personalisasi

#### **Theme System**
- 🌙 **Dark Mode** - Mode gelap untuk kenyamanan mata
- ☀️ **Light Mode** - Mode terang yang cerah
- 🎨 **Color Themes** - 3 pilihan warna primer (Blue, Green, Purple)
- 🔄 **Real-time Switching** - Perubahan tema tanpa refresh

#### **Font & Layout**
- 📝 **Font Size Options** - 3 ukuran font (Small, Medium, Large)
- 📐 **Sidebar Styles** - 3 tampilan sidebar (Default, Compact, Expanded)
- 📱 **Responsive Design** - Optimal di semua ukuran layar
- 🎯 **Dynamic Scaling** - Font scaling yang proporsional

#### **Multi-Language Support**
- 🇮🇩 **Bahasa Indonesia** - Bahasa utama aplikasi
- 🇬🇧 **English** - Support bahasa Inggris
- 🔄 **Instant Translation** - Perubahan bahasa real-time
- 🌐 **RTL/LTR Support** - Support untuk bahasa Arab/Hebrew

### 📊 Fitur Pelaporan & Analisis

#### **Statistik & Dashboard**
- 📈 **Guru Statistics** - Statistik kegiatan per guru
- 📊 **Activity Overview** - Ringkasan kegiatan mengajar
- 🎯 **Completion Tracking** - Tracking penyelesaian kegiatan
- 📅 **Daily Reports** - Laporan harian otomatis

#### **Data Management**
- 💾 **Data Persistence** - Penyimpanan data yang aman
- 📤 **Export Data** - Export data ke berbagai format
- 🔍 **Search & Filter** - Pencarian dan filter data
- 📋 **Data Validation** - Validasi data otomatis

### 🔧 Fitur Teknis

#### **Backend Features**
- ⚡ **Laravel 11** - Framework PHP modern
- 🗄️ **MySQL Database** - Database yang reliable
- 🔐 **Secure Authentication** - Sistem autentikasi yang aman
- 🚀 **API Ready** - RESTful API untuk integrasi

#### **Frontend Features**
- 🎨 **Tailwind CSS** - Utility-first CSS framework
- ⚡ **Alpine.js** - Interactive JavaScript components
- 🌙 **Dark Mode Support** - CSS variables untuk theming
- 📱 **Mobile Responsive** - Optimized untuk mobile devices

#### **File Management**
- 📎 **File Upload** - Upload lampiran kegiatan
- 🖼️ **Image Processing** - Processing gambar otomatis
- 📁 **Storage Management** - Manajemen file storage
- 🔒 **Secure Upload** - Upload file yang aman

## 🛠️ Teknologi yang Digunakan

### **Backend**
- **Laravel 11** - PHP Framework
- **MySQL** - Database Management
- **Eloquent ORM** - Database Abstraction
- **Blade Templating** - Template Engine

### **Frontend**
- **Tailwind CSS** - CSS Framework
- **Alpine.js** - JavaScript Framework
- **Font Awesome** - Icon Library
- **JavaScript ES6+** - Modern JavaScript

### **Development Tools**
- **Composer** - Dependency Manager
- **NPM** - Package Manager
- **Git** - Version Control
- **PHPUnit** - Testing Framework

## 📋 Persyaratan Sistem

### **Minimum Requirements**
- PHP 8.2+
- MySQL 8.0+ atau MariaDB 10.3+
- Composer 2.0+
- Node.js 16+ (untuk development)
- Web Server (Apache/Nginx)

### **Recommended Requirements**
- PHP 8.3+
- MySQL 8.0+
- 2GB RAM
- 10GB Storage
- SSL Certificate

## 🚀 Instalasi

### **1. Clone Repository**
```bash
git clone https://github.com/alnrafif/app-catatan-mengajar-guru
cd app-catatan-mengajar-guru
```

### **2. Install Dependencies**
```bash
composer install
npm install
```

### **3. Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

### **4. Database Setup**
```bash
php artisan migrate
php artisan db:seed
```

### **5. Link Storage**
```bash
php artisan storage:link
```

### **6. Build Assets**
```bash
npm run build
```

### **7. Start Application**
```bash
php artisan serve
```

## 📖 Panduan Penggunaan

### **Untuk Guru**
1. **Login** dengan kredensial yang diberikan
2. **Dashboard** menampilkan jadwal hari ini
3. **Input Kegiatan** untuk setiap jadwal yang ada
4. **Lihat Riwayat** untuk kegiatan sebelumnya
5. **Kustomisasi** tampilan di menu Pengaturan

### **Untuk Admin**
1. **Akses penuh** ke semua fitur
2. **Manajemen User** - tambah/edit user
3. **Laporan Global** - lihat semua data kegiatan
4. **Pengaturan Sistem** - konfigurasi aplikasi
5. **Monitoring** - pantau aktivitas sistem

## 🔧 Konfigurasi

### **Environment Variables**
```env
APP_NAME="Aplikasi Catatan Mengajar Guru"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=catatan_guru
DB_USERNAME=username
DB_PASSWORD=password
```

### **File Configuration**
- **Config/app.php** - Pengaturan aplikasi
- **Config/database.php** - Konfigurasi database
- **Config/filesystems.php** - Konfigurasi storage

### **Guidelines**
- Ikuti coding style yang sudah ditetapkan
- Tambahkan test untuk fitur baru
- Update dokumentasi yang relevan
- Pastikan semua test lolos

## 📝 Changelog

### **Version 1.0.0** - 2024-02-10
- ✨ Initial release
- ✅ Core features implemented
- ✅ Dark mode support
- ✅ Multi-language support
- ✅ Responsive design
- ✅ Settings panel

### **Enterprise Support**
- Email: arivinsantos4@gmail.com
- Phone: +62-895-6233-04949
- SLA: 24/7 Support

## 🏆 Lisensi

```
MIT License

Copyright (c) 2024 Aplikasi Catatan Mengajar Guru

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

### **Ringkasan Lisensi**
- ✅ **Gratis** untuk penggunaan personal dan komersial
- ✅ **Modifikasi** diperbolehkan
- ✅ **Distribusi** diperbolehkan
- ✅ **Private use** diperbolehkan
- ⚠️ **Wajib** menyertakan copyright dan license
- ⚠️ **Tidak ada warranty** dari developer

## 🙏 Kredit & Terima Kasih

### **Special Thanks**
- Laravel Team untuk framework yang amazing
- Tailwind CSS Team untuk utility-first CSS
- Font Awesome untuk icon library
- Semua kontributor dan tester

### **Resources & Libraries**
- [Laravel](https://laravel.com/) - PHP Framework
- [Tailwind CSS](https://tailwindcss.com/) - CSS Framework
- [Alpine.js](https://alpinejs.dev/) - JavaScript Framework
- [Font Awesome](https://fontawesome.com/) - Icon Library
- [GitHub Repository](https://github.com/alnrafif/app-catatan-mengajar-guru) - Source Code

---

<div align="center">
  <p>🌟 Jika aplikasi ini bermanfaat, jangan lupa untuk memberi ⭐ di GitHub!</p>
  <p>Made with ❤️ by Alnrafif</p>
  <p>© 2024 Aplikasi Catatan MengajarGuru. All rights reserved.</p>
</div>
