<?php
$koneksi = mysqli_connect("localhost", "root", "", "testing");


if (isset($_POST['login'])) {
    $akun = $_POST['akun'];
    $sandi = $_POST['sandi'];

    $sql = "SELECT * FROM guru WHERE akun ='$akun' AND sandi='$sandi'";
    $q1 = mysqli_query($koneksi, $sql);
    if ($q1->num_rows > 0) {
        header("location:guru.html");
        exit();
    } else {
        echo "akun tidak di temukan";
    }

    $sql2 = "SELECT * FROM siswa WHERE akun='$akun' AND sandi='$sandi'";
    $q2 = mysqli_query($koneksi, $sql2);
    if ($q2->num_rows > 0) {
        header("location:siswa.html");
    } else {
    }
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
    <h1>login</h1>
    <form action="" method="post">
        <label for="akun">akun</label>
        <input type="text" name="akun">
        <label for="sandi">sandi</label>
        <input type="text" name="sandi">
        <button type="submit" name="login" value=<?php echo date("h:i:sa") ?>>submit</button>
    </form>

</body>

</html>