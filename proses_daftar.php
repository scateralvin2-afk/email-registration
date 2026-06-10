<?php

include 'config/koneksi.php';

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "INSERT INTO peserta (nama, email)
            VALUES ('$nama', '$email')";

    if (mysqli_query($conn, $sql)) {

        $mail = new PHPMailer(true);

        try {

            // SMTP
            $mail->isSMTP();

            //$mail->SMTPDebug = 2;
            //$mail->Debugoutput = 'html';

            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            // GANTI DENGAN EMAIL GMAIL KAMU
            $mail->Username = 'scateralvin2@gmail.com';

            // GANTI DENGAN APP PASSWORD BARU
            $mail->Password = 'hnoqesdsuupgmmjw';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Mengatasi masalah SSL di Windows/Laragon
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];

            // Pengirim
            $mail->setFrom(
                'scateralvin2@gmail.com',
                'Admin Pendaftaran'
            );

            // Penerima
            $mail->addAddress($email, $nama);

            // Isi Email
            $mail->isHTML(true);
            $mail->Subject = 'Konfirmasi Pendaftaran';

            $mail->Body = "
                <h2>Pendaftaran Berhasil</h2>

                <p>Halo <b>$nama</b>,</p>

                <p>Terima kasih telah melakukan pendaftaran.</p>

                <p>Data Anda telah berhasil tersimpan pada sistem.</p>

                <p>Salam,<br>
                Admin Pendaftaran</p>
            ";

            $mail->send();

            echo "
            <!DOCTYPE html>
            <html>
            <head>
                <title>Berhasil</title>
            </head>
            <body>

                <h2>Pendaftaran Berhasil</h2>

                <p>Nama : <b>$nama</b></p>

                <p>Email konfirmasi berhasil dikirim ke:</p>

                <p><b>$email</b></p>

                <a href='index.php'>Daftar Lagi</a>

            </body>
            </html>
            ";

        } catch (Exception $e) {

            echo "<h3>Email gagal dikirim</h3>";
            echo "<b>Error:</b> " . $mail->ErrorInfo;
        }

    } else {

        echo "Gagal menyimpan data ke database.";
    }
}
?>