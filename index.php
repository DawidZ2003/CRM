<?php
session_start();

// Sprawdzenie, czy ktoś jest zalogowany
if (isset($_SESSION['user_name']) && isset($_SESSION['role'])) {
    $user = $_SESSION['user_name'] . " (" . $_SESSION['role'] . ")";
} else {
    $user = "Niezalogowany";
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>CRM - Menu główne</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <!-- Nagłówek -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">SYSTEM CRM</h1>
        <p class="text-muted">Prosty system zarządzania klientami</p>
    </div>

    <!-- Info o użytkowniku -->
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center">
            <h5>Zalogowany użytkownik:</h5>
            <p class="fs-4 fw-semibold text-primary"><?php echo $user; ?></p>
        </div>
    </div>

    <!-- Menu -->
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Rejestracja</h5>
                    <p class="card-text">Dodaj nowego klienta do systemu</p>
                    <a href="rejestracja.php" class="btn btn-outline-primary">Przejdź</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Klient</h5>
                    <p class="card-text">Zaloguj się jako klient</p>
                    <a href="login_klient.php" class="btn btn-success">Logowanie</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Pracownik</h5>
                    <p class="card-text">Zaloguj się jako pracownik</p>
                    <a href="login_pracownik.php" class="btn btn-primary">Logowanie</a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>