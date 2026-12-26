# Lab10Web (Praktikum 10-13)
## Instalasi
1. Salin folder ke htdocs/Lab10Web (XAMPP), jalankan Apache dan MySQL.
2. Import database.sql lewat phpMyAdmin; sesuaikan config.php.
3. Buka http://localhost/Lab10Web/auth/register, daftar, lalu login.
4. Akun admin: UPDATE users SET role='admin' WHERE email='email-anda';
Latihan OOP: http://localhost/Lab10Web/latihan/oop.php
## Route
artikel/{index,tambah,ubah,hapus,api-demo}, auth/{register,login,logout}, dashboard/{index,profil}, admin/kelola
## Tabel users
id, nama, email (unik), password_hash, role

## Endpoint
| Method | URL | Login | Respons |
|---|---|---|---|
| GET | /Lab10Web/api/artikel.php | Tidak | 200 `{"success":true,"data":[...]}` |
| POST | /Lab10Web/api/artikel.php | Ya (cookie session) | 201 `{"success":true,"message":"...","id":1}` |
| GET | /Lab10Web/api/artikel-list.php?q=&page=1 | Ya | 200 data + pagination |

Body POST (Content-Type: application/json): `{"judul":"Belajar API","isi":"Isi artikel"}`

Error: 400 input tidak valid, 401 belum login, 405 method tidak didukung, 500 kesalahan server.
