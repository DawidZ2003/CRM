<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'klient') {
    header("Location: index.php");
    exit();
}

$idk = $_SESSION['idk'];

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");
mysqli_set_charset($link, "utf8");

// pobranie zgłoszeń + zagadnienia + pracownik
$sql = "
SELECT p.*, z.nazwa, pr.nazwisko AS pracownik
FROM posty p
JOIN zagadnienia z ON p.idz = z.idz
LEFT JOIN pracownicy pr ON p.idp = pr.idp
WHERE p.idk = ?
ORDER BY p.datagodzina DESC
";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $idk);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Moje zgłoszenia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

<h2 class="mb-4 text-center">Moje zgłoszenia</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card mb-4 shadow">
    <div class="card-body">

        <h5>Zagadnienie: <?php echo $row['nazwa']; ?></h5>
        <small class="text-muted"><?php echo $row['datagodzina']; ?></small>

        <hr>

        <p><strong>Twoje pytanie:</strong><br>
        <?php echo $row['post_klienta']; ?></p>

        <?php if($row['post_pracownika']) { ?>

            <div class="alert alert-success">
                <strong>Odpowiedź pracownika (<?php echo $row['pracownik']; ?>):</strong><br>
                <?php echo $row['post_pracownika']; ?>
            </div>

            <!-- OCENA -->
            <?php if(!$row['ocena']) { ?>
                <form action="ocen.php" method="POST">
                    <input type="hidden" name="idr" value="<?php echo $row['idr']; ?>">

                    <label>Oceń odpowiedź:</label><br>

                    <?php for($i=1; $i<=5; $i++) { ?>
                        <input type="radio" name="ocena" value="<?php echo $i; ?>" required> <?php echo $i; ?>
                    <?php } ?>

                    <br><br>
                    <button class="btn btn-warning btn-sm">Wyślij ocenę</button>
                </form>
            <?php } else { ?>
                <p><strong>Twoja ocena:</strong> <?php echo $row['ocena']; ?>/5 ⭐</p>
            <?php } ?>

        <?php } else { ?>
            <div class="alert alert-secondary">
                Oczekiwanie na odpowiedź pracownika...
            </div>
        <?php } ?>

    </div>
</div>

<?php } ?>

<a href="klient.php" class="btn btn-secondary">← Powrót</a>

</div>

</body>
</html>