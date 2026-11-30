# E06 - The Endpoint of Portals (RESTful API)

## Identitas
- **Nama:** M Adhwa Athallah Tsani Anargya
- **NRP:** 5025251215
- **Kelas:** A

## Deskripsi Implementasi
Pada tahap E06 ini, backend aplikasi Todo List dimigrasi menjadi arsitektur **RESTful API** (`api.php`) berbasis format **JSON** menggunakan PDO. Frontend (`index.php` dan `script.js`) diperbarui untuk mengonsumsi endpoint API secara asinkron menggunakan Fetch API (`GET`, `POST`, `PUT`, dan `DELETE`) tanpa memuat ulang halaman.

## Daftar Endpoint & HTTP Response Code
| Method | Endpoint | Fungsi | Status Sukses | Status Error |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api.php?type={type}` | Mengambil daftar tugas berdasarkan kategori | `200 OK` | - |
| `GET` | `/api.php?id={id}` | Mengambil detail satu tugas berdasarkan ID | `200 OK` | `404 Not Found` |
| `POST` | `/api.php` | Menambahkan tugas baru | `201 Created` | `400 Bad Request` |
| `PUT` | `/api.php?id={id}` | Memperbarui data tugas berdasarkan ID | `200 OK` | `400 Bad Request`, `404 Not Found` |
| `DELETE` | `/api.php?id={id}` | Menghapus tugas berdasarkan ID | `200 OK` | `400 Bad Request`, `404 Not Found` |

---

## Bukti Pengujian API (Screenshots)

### 1. GET All Tasks (`200 OK`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 27 40" src="https://github.com/user-attachments/assets/dac5b69f-1f8a-4ef8-baaa-34988e8ed52c" />
<br>

### 2. GET Task Not Found (`404 Not Found`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 27 47" src="https://github.com/user-attachments/assets/500cdecc-a6f1-4026-a5da-b50a1f3d693f" />
<br>

### 3. POST Create Task (`201 Created`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 27 58" src="https://github.com/user-attachments/assets/3f7e8216-b286-4ec6-9c16-1b01a8410385" />
<br>

### 4. POST Validation Error (`400 Bad Request`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 28 11" src="https://github.com/user-attachments/assets/325de272-090d-4707-9f79-35e7943cff40" />
<br>

### 5. PUT Update Task (`200 OK`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 41 21" src="https://github.com/user-attachments/assets/198b9e1d-0e5f-47db-8763-2e2cf3e92e76" />
<br>

### 6. PUT Task Not Found (`404 Not Found`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 41 36" src="https://github.com/user-attachments/assets/647173b7-f80b-4b6f-9e97-b8d310a4c138" />
<br>

### 7. DELETE Task (`200 OK`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 31 13" src="https://github.com/user-attachments/assets/6b6c75b6-1f6d-4728-af6d-38705c20c428" />
<br>


### 8. DELETE Task Not Found (`404 Not Found`)
<br>
<img width="1470" height="956" alt="Screenshot 2026-11-30 at 14 31 17" src="https://github.com/user-attachments/assets/0ab67ece-8b8e-4c67-8f89-70c71ea6cef3" />
<br>
