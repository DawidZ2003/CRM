<?php
session_start();

// zabezpieczenie dostępu
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] != 'pracownik') {
    header("Location: index.php");
    exit();
}

$user = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel pracownika</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- Nagłówek -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Panel pracownika</h1>
        <p class="text-muted">Obsługa zgłoszeń klientów (CRM)</p>
    </div>

    <!-- Info o użytkowniku -->
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center">
            <h5>Zalogowany pracownik:</h5>
            <p class="fs-4 fw-semibold text-primary">
                <?php echo htmlspecialchars($user); ?>
            </p>
        </div>
    </div>

    <!-- Menu -->
    <div class="row g-4">

        <!-- OBSŁUGA ZGŁOSZEŃ -->
        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Obsługa zgłoszeń</h5>
                    <p class="card-text">
                        Wybierz zagadnienie i odpowiadaj klientom
                    </p>
                    <a href="wybierz_zagadnienie.php" class="btn btn-primary">
                        Przejdź
                    </a>
                </div>
            </div>
        </div>

        <!-- WSZYSTKIE ZGŁOSZENIA (opcjonalne) -->
        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Wszystkie zgłoszenia</h5>
                    <p class="card-text">
                        Podgląd obsłużonych zgłoszeń
                    </p>
                    <a href="zgloszenia.php" class="btn btn-outline-primary">
                        Przeglądaj
                    </a>
                </div>
            </div>
        </div>

        <!-- WYLOGOWANIE -->
        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Wyloguj</h5>
                    <p class="card-text">
                        Zakończ sesję
                    </p>
                    <a href="wyloguj.php" class="btn btn-danger">
                        Wyloguj
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>