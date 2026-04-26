<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'pracownik') {
    header("Location: index.php");
    exit();
}

if(!isset($_POST['idr']) || !isset($_POST['odpowiedz'])){
    die("Błąd danych");
}

$idr = $_POST['idr'];
$odpowiedz = $_POST['odpowiedz'];
$idp = $_SESSION['idp'];

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");
mysqli_set_charset($link, "utf8");

$sql = "UPDATE posty 
        SET post_pracownika = ?, idp = ?
        WHERE idr = ?";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "sii", $odpowiedz, $idp, $idr);
mysqli_stmt_execute($stmt);

header("Location: zgloszenia.php");
exit();
?>