<?php
session_start();

// zabezpieczenie dostępu
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'klient') {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel klienta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <!-- Nagłówek -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Panel klienta</h1>
        <p class="text-muted">Witaj w systemie CRM</p>
    </div>

    <!-- Info -->
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center">
            <h5>Zalogowany klient:</h5>
            <p class="fs-4 fw-semibold text-success"><?php echo $user; ?></p>
        </div>
    </div>

    <!-- Menu -->
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Moje zgłoszenia</h5>
                    <p class="card-text">Sprawdź swoje posty i odpowiedzi</p>
                    <a href="moje_zgloszenia.php" class="btn btn-outline-success">Przejdź</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Nowe zgłoszenie</h5>
                    <p class="card-text">Dodaj nowe zapytanie</p>
                    <a href="nowe_zgloszenie.php" class="btn btn-success">Dodaj</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Wyloguj</h5>
                    <p class="card-text">Zakończ sesję</p>
                    <a href="wyloguj.php" class="btn btn-danger">Wyloguj</a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>