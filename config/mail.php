<?php

// ====================================================================
// PENGATURAN EMAIL (PHPMailer)
// ====================================================================
// Konfigurasi ini akan digunakan di seluruh aplikasi untuk mengirim email.
// Ubah pengaturan di bawah ini sesuai dengan konfigurasi server email Anda.
// ====================================================================

return [
    // Pengaturan Server SMTP
    'host'       => 'smtp.gmail.com', // Server SMTP, contoh: smtp.gmail.com
    'smtp_auth'  => true,             // Aktifkan otentikasi SMTP
    'username'   => 'nofox373@gmail.com', // Username SMTP (alamat email Anda)
    'password'   => 'vddz ibmx lcio pqyh', // Password SMTP (gunakan App Password untuk Gmail)
    'smtp_secure'=> 'tls',            // Jenis enkripsi (tls atau ssl)
    'port'       => 587,              // Port TCP untuk koneksi (587 untuk tls, 465 untuk ssl)

    // Pengaturan Pengirim
    'from_email' => 'no-reply@domain.com', // Email yang akan ditampilkan sebagai pengirim
    'from_name'  => 'Admin PPDB SMPN 04'      // Nama yang akan ditampilkan sebagai pengirim
];
