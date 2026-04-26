<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'pracownik') {
    header("Location: index.php");
    exit();
}

$idp = $_SESSION['idp'];

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");
mysqli_set_charset($link, "utf8");

$sql = "
SELECT p.*, k.nazwisko AS klient, z.nazwa
FROM posty p
JOIN klienci k ON p.idk = k.idk
JOIN zagadnienia z ON p.idz = z.idz
WHERE p.idp = ?
ORDER BY p.datagodzina DESC
";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $idp);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Zgłoszenia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">

<h2 class="mb-4 text-center">Twoje zgłoszenia</h2>

<?php if(mysqli_num_rows($result) == 0) { ?>
    <div class="alert alert-info text-center">
        📭 Brak przypisanych zgłoszeń
    </div>
<?php } ?>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="card mb-4 shadow">
    <div class="card-body">

        <h5><?php echo htmlspecialchars($row['nazwa']); ?></h5>
        <small>Klient: <?php echo htmlspecialchars($row['klient']); ?></small><br>
        <small><?php echo $row['datagodzina']; ?></small>

        <hr>

        <p><strong>Pytanie:</strong><br>
        <?php echo htmlspecialchars($row['post_klienta']); ?></p>

        <?php if($row['post_pracownika']) { ?>
            <div class="alert alert-success">
                <strong>Twoja odpowiedź:</strong><br>
                <?php echo htmlspecialchars($row['post_pracownika']); ?>
            </div>
        <?php } else { ?>

            <!-- FORMULARZ ODPOWIEDZI -->
            <form action="odpowiedz.php" method="POST">
                <input type="hidden" name="idr" value="<?php echo $row['idr']; ?>">

                <textarea name="odpowiedz" class="form-control mb-2" placeholder="Wpisz odpowiedź..." required></textarea>

                <button class="btn btn-primary btn-sm">Odpowiedz</button>
            </form>

        <?php } ?>

        <?php if($row['ocena']) { ?>
            <p><strong>Ocena klienta:</strong> <?php echo $row['ocena']; ?>/5 ⭐</p>
        <?php } ?>

    </div>
</div>

<?php } ?>

<a href="pracownik.php" class="btn btn-secondary">← Powrót</a>

</div>
</body>
</html>