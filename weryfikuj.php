<?php
session_start();

// =====================
// SPRAWDZENIE DANYCH
// =====================
if(!isset($_POST['login']) || !isset($_POST['haslo'])){
    die("Brak danych logowania");
}

$user = $_POST['login'];
$pass = $_POST['haslo'];

// =====================
// ADMIN (NAJPIERW!)
// =====================
if($user === "admin" && $pass === "admin"){
    $_SESSION['loggedin'] = true;
    $_SESSION['role'] = 'admin';
    $_SESSION['user_name'] = 'Administrator';

    header("Location: admin.php");
    exit();
}

// =====================
// POŁĄCZENIE Z BAZĄ
// =====================
$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");

if(!$link){
    die("Błąd połączenia: ".mysqli_connect_errno()." ".mysqli_connect_error());
}

mysqli_set_charset($link, "utf8");

// =====================
// 1. PRACOWNIK
// =====================
$sql = "SELECT * FROM pracownicy WHERE nazwisko = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "s", $user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rekord = mysqli_fetch_assoc($result);

if($rekord && $rekord['haslo'] == $pass){

    $_SESSION['loggedin'] = true;
    $_SESSION['role'] = 'pracownik';
    $_SESSION['user_name'] = $rekord['nazwisko'];
    $_SESSION['idp'] = $rekord['idp'];

    // log pracownika
    $idp = $rekord['idp'];
    $data = date("Y-m-d H:i:s");

    $sql = "INSERT INTO logi_pracownikow (idp, datagodzina)
            VALUES (?, ?)";

    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "is", $idp, $data);
    mysqli_stmt_execute($stmt);

    header("Location: pracownik.php");
    exit();
}

// =====================
// 2. KLIENT
// =====================
$sql = "SELECT * FROM klienci WHERE nazwisko = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "s", $user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$rekord = mysqli_fetch_assoc($result);

if($rekord && $rekord['haslo'] == $pass){

    $_SESSION['loggedin'] = true;
    $_SESSION['role'] = 'klient';
    $_SESSION['user_name'] = $rekord['nazwisko'];
    $_SESSION['idk'] = $rekord['idk'];

    // =====================
    // LOGOWANIE KLIENTA
    // =====================
    $idk = $rekord['idk'];
    $data = date("Y-m-d H:i:s");
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];

    // przeglądarka (tylko nazwa)
    if(strpos($user_agent, 'Edg') !== false) $przegladarka = 'Edge';
    elseif(strpos($user_agent, 'Chrome') !== false) $przegladarka = 'Chrome';
    elseif(strpos($user_agent, 'Firefox') !== false) $przegladarka = 'Firefox';
    elseif(strpos($user_agent, 'Safari') !== false && strpos($user_agent, 'Chrome') === false) $przegladarka = 'Safari';
    else $przegladarka = 'Inna';

    // system (prosty)
    if(strpos($user_agent, 'Android') !== false) $system = 'Android';
    elseif(strpos($user_agent, 'iPhone') !== false) $system = 'iOS';
    elseif(strpos($user_agent, 'Windows') !== false) $system = 'Windows';
    elseif(strpos($user_agent, 'Mac') !== false) $system = 'MacOS';
    elseif(strpos($user_agent, 'Linux') !== false) $system = 'Linux';
    else $system = 'Inny';

    $sql = "INSERT INTO logi_klientow (idk, datagodzina, ip_address, przegladarka, system)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "issss", $idk, $data, $ip, $przegladarka, $system);
    mysqli_stmt_execute($stmt);

    header("Location: klient.php");
    exit();
}

// =====================
// BŁĄD
// =====================
echo "Niepoprawny login lub hasło!";

mysqli_close($link);
?>