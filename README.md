# Laravel CRUD Rumah Sakit & Pasien

Project ini dibuat untuk memenuhi **technical screening Web Programmer (Laravel)**.  
Aplikasi berbasis **Laravel 10**, **Bootstrap**, dan **jQuery**.

---

## Requirement
- PHP >= 8.1
- Laravel 10
- MySQL
- Composer
- Bootstrap 5
- jQuery

---

## Fitur Aplikasi
- Login menggunakan **username** (bukan email)
- CRUD **Data Rumah Sakit**
  - ID
  - Nama Rumah Sakit
  - Alamat
  - Email
  - Telepon
- CRUD **Data Pasien**
  - ID
  - Nama Pasien
  - Alamat
  - No Telepon
  - Rumah Sakit
- Relasi **Pasien → Rumah Sakit**
- Delete data menggunakan **AJAX**
- Filter Data Pasien berdasarkan Rumah Sakit (**AJAX**)
- Logout

---

## 🗄️ Struktur Database

### Tabel `users`
| Field | Type |
|------|------|
| id | bigint |
| username | varchar |
| password | varchar |
| created_at | timestamp |
| updated_at | timestamp |

### Tabel `rumah_sakits`
| Field | Type |
|------|------|
| id | bigint |
| nama_rumah_sakit | varchar |
| alamat | text |
| email | varchar |
| telepon | varchar |
| created_at | timestamp |
| updated_at | timestamp |

### Tabel `pasiens`
| Field | Type |
|------|------|
| id | bigint |
| nama_pasien | varchar |
| alamat | text |
| no_telepon | varchar |
| rumah_sakit_id | bigint (FK) |
| created_at | timestamp |
| updated_at | timestamp |

---

## Cara Instalasi

1. Clone repository
```bash
git clone https://github.com/rexaisanteee/laravel_rexaisanteee.git
cd laravel_rexaisanteee

> Akun login dibuat otomatis melalui seeder untuk memudahkan proses pengujian.
