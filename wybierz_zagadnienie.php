<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'pracownik') {
    header("Location: index.php");
    exit();
}

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");

if(!$link){
    die("Błąd połączenia z bazą");
}

mysqli_set_charset($link, "utf8");

// pobranie zagadnień
$result = mysqli_query($link, "SELECT * FROM zagadnienia");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Wybór zagadnienia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="text-center mb-4">Wybierz zagadnienie</h2>

    <form action="lista_zgloszen.php" method="GET" class="card p-4 shadow">

        <select name="idz" class="form-select mb-3" required>
            <option value="">-- wybierz --</option>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <option value="<?php echo $row['idz']; ?>">
                    <?php echo htmlspecialchars($row['nazwa']); ?>
                </option>
            <?php } ?>

        </select>

        <button class="btn btn-primary">Pokaż zgłoszenia</button>

    </form>

    <!-- POWRÓT -->
    <div class="text-center mt-3">
        <a href="pracownik.php" class="btn btn-secondary">
            ← Powrót do panelu
        </a>
    </div>

</div>

</body>
</html>