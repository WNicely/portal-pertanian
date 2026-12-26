Siapkan proyek ini agar bisa di-deploy ke Vercel dengan database
PostgreSQL Supabase dan foto di Supabase Storage (protokol S3).
1. Pasang league/flysystem-aws-s3-v3.
2. Unggah dan tampilkan foto memakai disk dari variabel UPLOAD_DISK
   (lokal: public, online: s3). Foto bawaan di public/images tetap tampil.
3. Cek dokumentasi terbaru runtime vercel-php, lalu buat vercel.json,
   api/index.php, dan .vercelignore yang sesuai dengan versi PHP proyek.
4. Atur agar Laravel jalan di filesystem read-only Vercel (view cache ke
   /tmp, log ke stderr, session dan cache tidak memakai file), HTTPS
   dipercaya, dan aset Vite dari npm run build ikut tersaji.
Jangan membaca atau menampilkan isi .env.production, dan jangan menulis
password atau key di file mana pun. Setelah selesai, jelaskan file yang
diubah dan daftar nama variabel yang harus saya isi di Vercel.