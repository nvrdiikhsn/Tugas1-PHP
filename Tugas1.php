<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Nilai Ujian</title>
</head>
<body>

<form method="get">
    <label>Nama</label><br>
    <input type="text" name="nama"><br><br>

    <label>Email</label><br>
    <input type="email" name="email"><br><br>

    <label>Nilai Ujian</label><br>
    <input type="number" name="nilai"><br><br>

    <input type="submit" value="Kirim" name="proses">
</form>

<?php
if (isset($_GET['proses'])) {

    $nama = $_GET['nama'];
    $email = $_GET['email'];
    $nilai = $_GET['nilai'];

    // struktur kendali
    if ($nilai > 70) {
        $keterangan = "Lulus";
    } else {
        $keterangan = "Remedial";
    }

    echo "Nama : $nama <br>";
    echo "Email : $email <br>";
    echo "Nilai : $nilai <br>";
    echo "Status : $keterangan <br>";
}
?>

</body>
</html>