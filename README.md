# E07 - The Surface Realm (Web Deployment)

## Identitas
- **Nama:** M Adhwa Athallah Tsani Anargya
- **NRP:** 5025251215
- **Kelas:** A

## Informasi Deployment
- **Live URL (HTTPS):** https://adhwa-todo.infinityfreeapp.com
- **Jenis Hosting:** Shared Hosting (InfinityFree) dengan MySQL Database & Free SSL

## Langkah-Langkah Deployment
1. **Manajemen Kredensial (`.env`):** Memindahkan kredensial koneksi database (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) dari `config.php` ke dalam file `.env` yang dikecualikan dari repository GitHub menggunakan `.gitignore`, serta menyertakan `.env.example` sebagai template.
2. **Export & Import Database:** Melakukan export database lokal `todo_e04` menjadi file `.sql`, membuat database baru `if0_43571787_todo` pada panel MySQL Databases InfinityFree (`sql300.infinityfree.com`), dan meng-import tabel `tasks` melalui phpMyAdmin.
3. **Upload Aplikasi ke Server:** Mengunggah seluruh source code aplikasi (`index.php`, `api.php`, `config.php`, aset frontend, dan PWA) ke direktori `htdocs` pada File Manager serta mengonfigurasi file `.env` di server.
4. **Konfigurasi HTTPS (SSL):** Menerbitkan dan memasang sertifikat SSL gratis melalui menu *Free SSL Certificates* agar aplikasi web dan REST API dapat diakses secara publik melalui protokol HTTPS.

## Bukti Live Deployment (Screenshots)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 15 16 19" src="https://github.com/user-attachments/assets/f1a51985-9769-413d-9ca8-210f2ac7e6a0" />
<br>
