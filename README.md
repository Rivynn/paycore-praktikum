# 🚀 Payroll Management System (Laravel 12)

README ini **KHUSUS untuk PEMULA**.

---

## ✅ Yang Harus Ada di Komputer

Pastikan software berikut **sudah terinstall**:

- **PHP 8.2 atau lebih baru**
- **Composer**
- **Node.js (npm)**

Cek di terminal:

```bash
php -v
composer -V
node -v
npm -v
```

Jika semua muncul versinya, lanjut.

---

## 🖥️ Cara Buka Terminal

### Windows
1. Buka folder project
2. Klik address bar (tempat path folder)
3. Ketik `cmd`
4. Tekan **Enter**

Atau:
- Klik kanan folder → **Open in Terminal**

---

## ▶️ Cara Menjalankan Aplikasi

### 1. Masuk ke Folder Project
```bash
cd payroll-system
```

### 2. Install Dependency Laravel
```bash
composer install
```

### 3. Copy File Environment
```bash
copy .env.example .env
```

### 4. Generate App Key
```bash
php artisan key:generate
```

### 5. Database
Aplikasi ini **sudah menggunakan SQLite**.  
Tidak perlu setting database apa pun.

---

### 6. Jalankan Migration & Seeder
```bash
php artisan migrate --seed
```

---

### 7. Install Frontend Dependency
```bash
npm install
```

---

### 8. Jalankan Frontend (Development Mode)
```bash
npm run dev
```

⚠️ **JANGAN TUTUP TERMINAL INI**

---

### 9. Jalankan Server Laravel
Buka **terminal baru**, lalu jalankan:

```bash
php artisan serve
```

---

## 🌐 Buka Aplikasi

Buka browser dan akses:

```
http://127.0.0.1:8000
```

🎉 **SELESAI — APLIKASI SUDAH JALAN**

---

## ❗ Jika Terjadi Error

Coba jalankan:

```bash
php artisan optimize:clear
```

Lalu refresh browser.

---

## 📌 Catatan

- Tidak pakai Docker
- Tidak pakai XAMPP / Laragon
- Tidak pakai pnpm / yarn
- Tidak pakai build production
- Khusus **local development**

---

🔥 Jika kamu pemula, **jangan loncat step**.
