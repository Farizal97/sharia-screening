# Saham Syariah - API Screening & Market Watch

Proyek ini dibuat untuk memenuhi tugas seleksi Full Stack Developer. Sistem ini mencakup fitur pemantauan harga saham (Frontend) dan API screening emiten berdasarkan rasio utang (Backend).

## Fitur Utama
- **Market Watch**: Dashboard responsif dengan fitur pencarian real-time dan indikator perubahan harga (Tailwind CSS).
- **API Screening**: Endpoint `GET /api/sharia-stocks` untuk memfilter emiten dengan Debt to Asset Ratio < 45% (Laravel 11).

## Spesifikasi Teknis
- **Backend**: Laravel 11.x
- **Frontend**: Tailwind CSS (Responsive Grid & Table)
- **Database**: MySQL

## Instruksi Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com
   cd sharia-screening
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Konfigurasi Database**
   - Buat database baru di MySQL dengan nama `sharia_market`.
   - Copy `.env.example` menjadi `.env`.
   - Sesuaikan konfigurasi database di file `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=sharia_market
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. **Migrasi & Seed Data**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan Server**
   ```bash
   php artisan serve
   ```

## Endpoint & URL Testing
- **Halaman Utama (Market Watch)**: `http://127.0.0`
- **API Screening (JSON)**: `http://127.0.0api/sharia-stocks`
