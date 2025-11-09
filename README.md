# Laravel Dashboard - CRUD Application with Docker

Aplikasi CRUD Dashboard menggunakan Laravel 12, Livewire, dan MySQL yang di-containerize dengan Docker Compose.

## Deskripsi

Aplikasi ini adalah sistem manajemen dashboard yang menyediakan:
- **CRUD Products**: Manajemen produk dengan informasi nama, deskripsi, harga, dan stok
- **CRUD Users**: Manajemen pengguna dengan autentikasi
- **Dashboard**: Interface yang user-friendly dengan Laravel Livewire + Flux UI
- **Authentication**: Sistem login menggunakan Laravel Fortify

## Arsitektur

### Diagram Arsitektur
```
┌─────────────────────────────────────────────────────────┐
│                    Docker Compose                        │
├─────────────────────────────────────────────────────────┤
│                                                           │
│  ┌──────────┐    ┌──────────┐    ┌──────────┐          │
│  │  Nginx   │───▶│   PHP    │───▶│  MySQL   │          │
│  │  :8000   │    │   App    │    │  :3306   │          │
│  └──────────┘    └──────────┘    └──────────┘          │
│                         │                                 │
│                         ▼                                 │
│                  ┌──────────┐                            │
│                  │   Node   │                            │
│                  │  (Vite)  │                            │
│                  │  :5173   │                            │
│                  └──────────┘                            │
│                                                           │
└─────────────────────────────────────────────────────────┘
```

### Komponen

1. **Nginx** (Port 8000)
   - Web server sebagai reverse proxy
   - Melayani aplikasi Laravel

2. **PHP-FPM Application** (app)
   - Laravel 12 Framework
   - Livewire untuk reactive components
   - Laravel Fortify untuk authentication

3. **MySQL Database** (Port 3306)
   - Database persistent dengan Docker volume
   - Menyimpan data products dan users

4. **Node.js (Vite)** (Port 5173)
   - Build tools untuk frontend assets
   - Hot module replacement untuk development

### Network
- Semua services terhubung melalui `laravel_network` (bridge network)
- Services dapat saling berkomunikasi menggunakan nama container

### Data Persistence
- **mysql_data volume**: Menyimpan data database secara persistent
- Data tetap ada meskipun container di-restart atau di-rebuild

## Cara Menjalankan

### Prerequisites
- Docker Desktop atau Docker Engine (20.10+)
- Docker Compose (v2.0+)
- Git

### Langkah-langkah

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd dashboard
   ```

2. **Setup Environment**
   ```bash
   # Copy environment file untuk Docker
   cp .env.docker .env
   ```

3. **Jalankan Docker Compose**
   ```bash
   # Build dan start semua services
   docker-compose up -d
   ```

4. **Install Dependencies & Setup Database**
   ```bash
   # Masuk ke container app
   docker exec -it laravel_app bash

   # Install PHP dependencies
   composer install

   # Generate application key
   php artisan key:generate

   # Run migrations
   php artisan migrate

   # (Optional) Seed database dengan data dummy
   php artisan db:seed

   # Exit container
   exit
   ```

5. **Install Node Dependencies (Jika belum auto-running)**
   ```bash
   docker exec -it laravel_node sh
   npm install
   npm run dev
   ```

6. **Akses Aplikasi**
   - Website: http://localhost:8000
   - Register akun baru atau login

## Fitur-fitur

### 1. Products Management
- **List Products**: Lihat semua produk dengan pagination dan search
- **Create Product**: Tambah produk baru dengan form validasi
- **Edit Product**: Update informasi produk
- **Delete Product**: Hapus produk dengan konfirmasi

### 2. Users Management
- **List Users**: Lihat semua user terdaftar
- **Create User**: Tambah user baru
- **Edit User**: Update informasi user dan password
- **Delete User**: Hapus user (kecuali user yang sedang login)

### 3. Authentication
- Register pengguna baru
- Login/Logout
- Password management
- Two-factor authentication (optional)

## Perintah Docker

### Menjalankan Services
```bash
# Start semua services
docker-compose up -d

# Start dengan rebuild
docker-compose up -d --build

# Lihat logs
docker-compose logs -f

# Logs service tertentu
docker-compose logs -f app
```

### Menghentikan Services
```bash
# Stop semua services
docker-compose down

# Stop dan hapus volumes (HATI-HATI: Data akan hilang)
docker-compose down -v
```

### Management Commands
```bash
# Masuk ke container app
docker exec -it laravel_app bash

# Jalankan artisan command
docker exec -it laravel_app php artisan migrate
docker exec -it laravel_app php artisan tinker

# Masuk ke MySQL
docker exec -it laravel_mysql mysql -u laravel -p
# Password: password
```

## Database Schema

### Products Table
```sql
- id: bigint (PK)
- name: varchar(255)
- description: text (nullable)
- price: decimal(10,2)
- stock: int
- created_at: timestamp
- updated_at: timestamp
```

### Users Table
```sql
- id: bigint (PK)
- name: varchar(255)
- email: varchar(255) unique
- password: varchar(255)
- email_verified_at: timestamp (nullable)
- created_at: timestamp
- updated_at: timestamp
```

## Technology Stack

- **Backend**: Laravel 12, PHP 8.2
- **Frontend**: Livewire, Flux UI, Tailwind CSS
- **Database**: MySQL 8.0
- **Web Server**: Nginx
- **Containerization**: Docker & Docker Compose
- **Build Tools**: Vite, Node.js 18

## Struktur Direktori

```
dashboard/
├── app/
│   ├── Models/
│   │   ├── Product.php
│   │   └── User.php
│   └── Livewire/
├── database/
│   └── migrations/
│       └── create_products_table.php
├── docker/
│   └── nginx/
│       └── conf.d/
│           └── default.conf
├── resources/
│   └── views/
│       ├── livewire/
│       │   ├── products/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   └── edit.blade.php
│       │   └── users/
│       │       ├── index.blade.php
│       │       ├── create.blade.php
│       │       └── edit.blade.php
│       ├── products/
│       └── users/
├── routes/
│   └── web.php
├── docker-compose.yml
├── Dockerfile
├── .env.docker
└── README.md
```

## Troubleshooting

### Port sudah digunakan
Jika port 8000, 3306, atau 5173 sudah digunakan, edit `docker-compose.yml`:
```yaml
ports:
  - "8080:80"  # Ganti 8000 ke 8080
```

### Permission Issues
```bash
# Fix storage permissions
docker exec -it laravel_app chmod -R 777 storage bootstrap/cache
```

### Database Connection Error
```bash
# Restart MySQL container
docker-compose restart mysql

# Check MySQL logs
docker-compose logs mysql
```

### Rebuild Container
```bash
# Rebuild semua containers
docker-compose down
docker-compose up -d --build
```

## Development

### Menjalankan Migrations Baru
```bash
docker exec -it laravel_app php artisan migrate
```

### Membuat Model/Migration/Controller
```bash
docker exec -it laravel_app php artisan make:model NamaModel -m
docker exec -it laravel_app php artisan make:controller NamaController
```

### Running Tests
```bash
docker exec -it laravel_app php artisan test
```

## Security Notes

- Ganti `APP_KEY` di production
- Ubah password database default
- Jangan commit file `.env` ke repository
- Gunakan HTTPS di production