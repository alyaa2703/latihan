UAS Demo Quick Checklist

- [ ] Jalankan migrasi dan seeder:

  ```bash
  php artisan migrate --seed
  ```

- [ ] Pastikan storage link dibuat (untuk profile images):

  ```bash
  php artisan storage:link
  ```

- [ ] Jalankan build assets (opsional untuk development):

  ```bash
  npm install
  npm run dev
  ```

- [ ] Jalankan server lokal:

  ```bash
  php artisan serve
  ```

- [ ] Login ke `/login` menggunakan demo user (jika sudah di-seed):
  - Email: `john@example.com`
  - Password: `password123`

- [ ] Akses admin dashboard: `/admin/dashboard`.

- [ ] Edit profile di `/admin/profile/edit` dan upload foto untuk Amel (file `amel.jpg` akan ditempatkan otomatis di `public/img/amel.jpg`).

- [ ] Tes CRUD Skills & Projects di `/admin/skills` dan `/admin/projects` (create/edit/delete).

- [ ] Verifikasi halaman publik menampilkan data dari database (Profile, Skills, Projects, Kontak).

- [ ] Bersihkan cache views jika perubahan tidak muncul:

  ```bash
  php artisan view:clear
  php artisan cache:clear
  ```

Catatan: Jika upload gambar gagal agar terlihat di homepage, periksa permission folder `public/img` dan jalankan perintah `php artisan storage:link` jika menggunakan storage path di profile.
