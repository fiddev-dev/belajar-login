<?php
$koneksi = mysqli_connect("localhost", "root", "", "testing");

if (isset($_POST['submit'])) {
    $akun = $_POST['akun'];
    $sandi = $_POST['sandi'];

    $sql = "INSERT INTO guru VALUES ('$akun','$sandi')";
    mysqli_query($koneksi, $sql);
    echo "data terkirim";
}
if (isset($_POST['submit-siswa'])) {
    $akunSiswa = $_POST['akun-siswa'];
    $sandiSiswa = $_POST['sandi-siswa'];

    $sql2 = "INSERT INTO siswa VALUES ('$akunSiswa','$sandiSiswa')";
    $q1 = mysqli_query($koneksi, $sql2);
    echo "data siswa terkirim";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>login guru</h1>
    <form action="" method="post">
        <label for="akun">akun</label>
        <input type="text" name="akun">
        <label for="sandi">sandi</label>
        <input type="text" name="sandi">
        <button type="submit" name="submit">submit</button>
    </form>
    <h1>login siswa</h1>
    <form action="" method="post">
        <label for="akun-siswa">akun</label>
        <input type="text" name="akun-siswa">
        <label for="sandi-siswa">sandi</label>
        <input type="text" name="sandi-siswa">
        <button type="submit" name="submit-siswa">submit</button>

    </form>
    <a href="login.php">link</a>
</body>

</html>