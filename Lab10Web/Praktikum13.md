# Ringkasan Laporan Praktikum 13 — Lab10Web

- **Identitas:** NIM `312510106`, Nama `Jezen Dwiki Erlangga`, GitHub `jezendwikier-max`, proyek `Lab10Web` (`Apache 2.4.58`, `PHP 8.2.12`, `MySQL/MariaDB`, Chrome DevTools).
- **Cakupan:** Pengujian autentikasi & akses (`TC-01`–`TC-04`), CRUD & API (`TC-05`–`TC-10`), Pagination & Pencarian AJAX (`AJ-01`–`AJ-08`), debugging (`Console`/`Network`), audit performa (Lighthouse), dan usability (`U-01`–`U-05`, 3 responden, skala `1–5`).
- **Temuan Awal:** Pada `api-demo.php` terlihat beberapa request `artikel.php` gagal di samping `200 OK`; perlu verifikasi tab `Response/Preview`, *prepared statement* & *whitelist* sort di `api/artikel-list.php`, serta sensor cookie/kredensial.

---

## Lampiran Screenshot 

### 1. Autentikasi & Sesi
- **Login Valid (`TC-01`)**
  <img width="1920" height="1080" alt="Screenshot (384)" src="https://github.com/user-attachments/assets/cfdf53d5-cb63-4218-989c-58324db12f11" />

- **Login Gagal (`TC-02`)**
  - File: <img width="1920" height="1080" alt="Screenshot (383)" src="https://github.com/user-attachments/assets/70561881-d943-48ae-a85c-ab0d0a5ab855" />

- **Akses Tanpa Sesi (`TC-03`) & Logout + Back (`TC-04`)**
  - File: <img width="1920" height="1080" alt="Screenshot (382)" src="https://github.com/user-attachments/assets/d7c6f7d8-d176-4827-9fb5-c2d111d08140" />


### 2. CRUD & API (`api-demo.php` / `artikel.php`)
- **UI & Network Headers (`TC-06`)**
  - File: <img width="1920" height="1080" alt="Screenshot (377)" src="https://github.com/user-attachments/assets/ab23cb12-eb05-45de-9601-f5a32968d3ce" />


- **Tab Response / Preview JSON & Console**
  - File: <img width="1920" height="1080" alt="Screenshot (378)" src="https://github.com/user-attachments/assets/e0c91ac9-ccce-47ea-aad5-265ed7612474" />


### 3. Audit Performa 
- **Lighthouse — Halaman Login**
<img width="1920" height="1080" alt="Screenshot (389)" src="https://github.com/user-attachments/assets/fb9f936d-71d1-4940-8fdf-28a4ada21262" />

<img width="1920" height="1080" alt="Screenshot (390)" src="https://github.com/user-attachments/assets/1a7dc32e-8585-412c-8615-8fe972b6476d" />


- **Lighthouse — Halaman Artikel (Sesudah Optimasi)**
  
<img width="1920" height="1080" alt="Screenshot (391)" src="https://github.com/user-attachments/assets/7d774ff6-cfe1-47fa-a2cb-06b3324ce854" />
<img width="1920" height="1080" alt="Screenshot (392)" src="https://github.com/user-attachments/assets/ae47cfd7-10a4-4360-8ce2-622628e2c576" />

