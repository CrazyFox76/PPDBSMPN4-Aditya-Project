<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Memuat autoloader dari Composer
if (file_exists('vendor/autoload.php')) {
    require 'vendor/autoload.php';
} else {
    die("PHPMailer belum terpasang. Silakan jalankan 'composer require phpmailer/phpmailer' di terminal Anda.");
}

require 'config/database.php';
require 'lib/functions.php';

// Memuat konfigurasi email yang dinamis
$mailConfig = require 'config/mail.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Email harus diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $user = findUserByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(50));
            $expires = time() + 3600; // 1 jam

            $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires) VALUES (?, ?, ?)");
            $stmt->bind_param('ssi', $email, $token, $expires);
            $stmt->execute();

            $reset_link = "http://localhost/ppdb-app-main/reset_password.php?token=" . $token;
            
            $mail = new PHPMailer(true);

            try {
                // Menggunakan Konfigurasi Server SMTP dari file config/mail.php
                $mail->isSMTP();
                $mail->Host       = $mailConfig['host'];
                $mail->SMTPAuth   = $mailConfig['smtp_auth'];
                $mail->Username   = $mailConfig['username'];
                $mail->Password   = $mailConfig['password'];
                $mail->SMTPSecure = $mailConfig['smtp_secure'] == 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = $mailConfig['port'];

                // Penerima
                $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']);
                $mail->addAddress($email, $user['nama'] ?? 'Pengguna'); // Menggunakan nama user jika ada

                // Konten Email
                $mail->isHTML(true);
                $mail->Subject = 'Permintaan Reset Password';
                $mail->Body    = "Halo " . ($user['nama'] ?? 'Pengguna') . ",<br><br>Anda menerima email ini karena ada permintaan untuk mereset password akun Anda.<br>Silakan klik link di bawah ini untuk melanjutkan:<br><a href='{$reset_link}'>{$reset_link}</a><br><br>Jika Anda tidak merasa meminta reset password, abaikan saja email ini.<br><br>Terima kasih.";
                $mail->AltBody = "Halo " . ($user['nama'] ?? 'Pengguna') . ",\n\nAnda menerima email ini karena ada permintaan untuk mereset password akun Anda.\nSilakan salin dan tempel link berikut di browser Anda untuk melanjutkan:\n{$reset_link}\n\nJika Anda tidak merasa meminta reset password, abaikan saja email ini.\n\nTerima kasih.";

                $mail->send();
                $message = 'Jika akun dengan email tersebut ada, tautan pengaturan ulang kata sandi telah dikirim.';
            } catch (Exception $e) {
                $error = "Gagal mengirim email. Periksa konfigurasi di config/mail.php atau coba lagi nanti.";
            }
        } else {
            $message = "Jika akun dengan email tersebut ada, tautan pengaturan ulang kata sandi telah dikirim.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - PPDB Online 2025</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

    <div class="flex min-h-screen items-center justify-center p-8 sm:p-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                 <a href="index.php" class="inline-flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                    <span class="text-xl font-bold text-gray-800">PPDB SMPN 4 Online</span>
                </a>
            </div>

            <h2 class="text-3xl font-bold text-gray-900 mb-2 text-center">Lupa Kata Sandi</h2>
            <p class="text-gray-600 mb-8 text-center">Masukkan alamat email Anda di bawah ini untuk menerima tautan pengaturan ulang kata sandi.</p>

            <?php if (!empty($message)): ?>
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                    <p class="text-sm text-green-700"><?php echo htmlspecialchars($message); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                    <p class="text-sm text-red-700"><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

            <form action="forgot_password.php" method="POST" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" id="email" required placeholder="Masukkan alamat email Anda" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:outline-none focus:border-sky-500 transition">
                </div>

                <div>
                    <button type="submit" class="w-full bg-sky-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-sky-700 transition">
                        Kirim Tautan Atur Ulang
                    </button>
                </div>
            </form>

            <div class="text-center mt-8">
                <p class="text-gray-600">Kembali ke <a href="login.php" class="font-semibold text-sky-600 hover:underline">halaman login</a></p>
            </div>
        </div>
    </div>

</body>
</html>
