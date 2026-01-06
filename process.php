<?php
// Cek method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Akses tidak valid!";
    exit;
}

// Tangkap & sanitasi data
$name = htmlspecialchars(trim($_POST['name']));
$message = htmlspecialchars(trim($_POST['message']));

// Validasi
if (strlen($name) < 3) {
    echo "❌ Nama minimal 3 karakter<br><br>";
    echo "<a href='index.php'>Kembali ke Form</a>";
    exit;
}

if (strlen($message) < 10) {
    echo "❌ Pesan minimal 10 karakter<br><br>";
    echo "<a href='index.php'>Kembali ke Form</a>";
    exit;
}

// Jika valid
echo "✅ Terima kasih <b>$name</b>, pesan Anda:<br><br>";
echo "<i>$message</i>";
