<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");
mysqli_set_charset($link, "utf8");

// =====================
// PODSTAWOWE LICZNIKI
// =====================
$zapytania = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM posty"))[0];

$odpowiedzi = mysqli_fetch_row(mysqli_query($link, "
SELECT COUNT(*) FROM posty WHERE post_pracownika IS NOT NULL
"))[0];

// =====================
// ODPOWIEDZI WG PRACOWNIKÓW
// =====================
$q_prac = mysqli_query($link, "
SELECT pr.nazwisko, COUNT(p.idr) as ile
FROM posty p
JOIN pracownicy pr ON p.idp = pr.idp
WHERE p.post_pracownika IS NOT NULL
GROUP BY pr.idp
");

// średnia liczba odpowiedzi
$srednia = mysqli_fetch_row(mysqli_query($link, "
SELECT AVG(cnt) FROM (
    SELECT COUNT(*) as cnt 
    FROM posty 
    WHERE post_pracownika IS NOT NULL 
    GROUP BY idp
) t
"))[0];

// =====================
// ODPOWIEDZI WG ZAGADNIEŃ
// =====================
$q_zag = mysqli_query($link, "
SELECT z.nazwa, COUNT(p.idr) as ile
FROM posty p
JOIN zagadnienia z ON p.idz = z.idz
WHERE p.post_pracownika IS NOT NULL
GROUP BY z.idz
");

// =====================
// ŚREDNIA OCEN PRACOWNIKÓW
// =====================
$q_oceny = mysqli_query($link, "
SELECT pr.nazwisko, AVG(p.ocena) as srednia
FROM posty p
JOIN pracownicy pr ON p.idp = pr.idp
WHERE p.ocena IS NOT NULL
GROUP BY pr.idp
");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Panel admina</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">

<h1 class="text-center mb-5">Panel administratora</h1>

<!-- LICZNIKI -->
<div class="card p-3 mb-3">
    <b>Wszystkie zapytania:</b> <?php echo $zapytania; ?>
</div>

<div class="card p-3 mb-3">
    <b>Wszystkie odpowiedzi:</b> <?php echo $odpowiedzi; ?>
</div>

<!-- PRACOWNICY -->
<h4>Efektywność pracowników</h4>
<ul class="list-group mb-4">
<?php while($row = mysqli_fetch_assoc($q_prac)) {

    $symbol = "🧍";

    if($row['ile'] < $srednia * 0.5) $symbol = "🐌";
    elseif($row['ile'] < $srednia) $symbol = "🐢";
    elseif($row['ile'] > $srednia * 1.5) $symbol = "🐆";

?>
    <li class="list-group-item">
        <?php echo $row['nazwisko']." - ".$row['ile']." ".$symbol; ?>
    </li>
<?php } ?>
</ul>

<!-- ZAGADNIENIA -->
<h4>Odpowiedzi wg zagadnień</h4>
<ul class="list-group mb-4">
<?php while($row = mysqli_fetch_assoc($q_zag)) { ?>
    <li class="list-group-item">
        <?php echo $row['nazwa']." - ".$row['ile']; ?>
    </li>
<?php } ?>
</ul>

<!-- OCENY -->
<h4>Średnia ocen pracowników</h4>
<ul class="list-group mb-4">
<?php while($row = mysqli_fetch_assoc($q_oceny)) { ?>
    <li class="list-group-item">
        <?php 
            echo $row['nazwisko']." - ".round($row['srednia'],2)." ";
            echo str_repeat("⭐", round($row['srednia']));
        ?>
    </li>
<?php } ?>
</ul>

<!-- WYLOGOWANIE -->
<div class="text-center">
    <a href="wyloguj.php" class="btn btn-danger">Wyloguj</a>
</div>

</div>
</body>
</html>