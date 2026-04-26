<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'klient') {
    header("Location: index.php");
    exit();
}

$link = mysqli_connect("127.0.0.1","dm81079_z15","Dawidek7003#","dm81079_z15");
mysqli_set_charset($link, "utf8");

// pobranie zagadnień
$sql = "SELECT * FROM zagadnienia";
$result = mysqli_query($link, $sql);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Nowe zgłoszenie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4 text-center">Nowe zgłoszenie</h2>

    <div class="card shadow p-4">
        <form action="dodaj_post.php" method="POST">

            <!-- wybór zagadnienia -->
            <div class="mb-3">
                <label class="form-label">Wybierz zagadnienie</label>
                <select name="idz" class="form-select" required>
                    <option value="">-- wybierz --</option>

                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <option value="<?php echo $row['idz']; ?>">
                            <?php echo htmlspecialchars($row['nazwa']); ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <!-- pytanie -->
            <div class="mb-3">
                <label class="form-label">Treść pytania</label>
                <textarea name="post_klienta" class="form-control" rows="5" required
                placeholder="Np. Proszę o włączenie dodatkowej usługi pakietu internetu..."></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Wyślij zgłoszenie
            </button>

        </form>
    </div>

    <!-- POWRÓT -->
    <div class="text-center mt-3">
        <a href="klient.php" class="btn btn-secondary">
            ← Powrót do panelu
        </a>
    </div>

</div>

</body>
</html>