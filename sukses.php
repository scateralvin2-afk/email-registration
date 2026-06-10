<?php
$nama = $_GET['nama'] ?? '';
$email = $_GET['email'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Berhasil</title>
</head>
<body>

<h2>Pendaftaran Berhasil</h2>

<p>Selamat, <b><?php echo htmlspecialchars($nama); ?></b></p>

<p>Email konfirmasi telah dikirim ke:</p>

<p><b><?php echo htmlspecialchars($email); ?></b></p>

<a href="index.php">Kembali</a>

</body>
</html>