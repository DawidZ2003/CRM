<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'klient') {
    header("Location: index.php");
    exit();
}

if(!isset($_POST['idr']) || !isset($_POST['ocena'])){
    die("Błąd danych");
}

$idr = $_POST['idr'];
$ocena = $_POST['ocena'];

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");
mysqli_set_charset($link, "utf8");

$sql = "UPDATE posty SET ocena = ? WHERE idr = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "ii", $ocena, $idr);
mysqli_stmt_execute($stmt);

header("Location: moje_zgloszenia.php");
exit();
?>