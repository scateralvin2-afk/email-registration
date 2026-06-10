<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "12345",
    "pendaftaran_email"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}