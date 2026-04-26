<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'klient') {
    header("Location: index.php");
    exit();
}

if(!isset($_POST['idz']) || !isset($_POST['post_klienta'])){
    die("Brak danych");
}

$idk = $_SESSION['idk'];
$idz = $_POST['idz'];
$post = $_POST['post_klienta'];
$data = date("Y-m-d H:i:s");

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");
mysqli_set_charset($link, "utf8");

$sql = "INSERT INTO posty (idk, idz, datagodzina, post_klienta)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "iiss", $idk, $idz, $data, $post);
mysqli_stmt_execute($stmt);

header("Location: klient.php");
exit();
?>