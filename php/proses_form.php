<?php
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Akses langsung tidak diizinkan. <a href='form_input.php'>Kembali ke Form</a>";
    exit;
}

$nama = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$pass = $_POST["pass"] ?? "";
$tglLahir = trim($_POST["tgl_lahir"] ?? "");
$jk = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = trim($_POST["alamat"] ?? "");

if (!is_array($hobi)) {
    $hobi = [];
}
$hobiText = empty($hobi) ? "-" : implode(", ", array_map("e", $hobi));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Input Form</title>
</head>
<body>
  <h2>Data Mahasiswa Diterima</h2>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>Nama Lengkap</th><td><?= e($nama) ?></td></tr>
    <tr><th>Email</th><td><?= e($email) ?></td></tr>
    <tr><th>Password</th><td><?= $pass !== "" ? str_repeat("*", strlen($pass)) : "-" ?></td></tr>
    <tr><th>Tanggal Lahir</th><td><?= e($tglLahir) ?></td></tr>
    <tr><th>Jenis Kelamin</th><td><?= e($jk) ?></td></tr>
    <tr><th>Agama</th><td><?= e($agama) ?></td></tr>
    <tr><th>Hobi</th><td><?= $hobiText ?></td></tr>
    <tr><th>Alamat Lengkap</th><td><?= nl2br(e($alamat)) ?></td></tr>
  </table>
  <p><a href="form_input.php">Input Lagi</a></p>
</body>
</html>