<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Form Kontak</h2>

<form action="process.php" method="POST">
    <label>Nama:</label><br>
    <input type="text" name="name"><br><br>

    <label>Pesan:</label><br>
    <textarea name="message"></textarea><br><br>

    <button type="submit">Kirim</button>
</form>

<script src="script.js"></script>
</body>
</html>
