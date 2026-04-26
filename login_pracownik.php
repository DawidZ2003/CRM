<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie pracownika</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Ikony -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
        }
        .login-card {
            border-radius: 15px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #4e73df;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card login-card shadow-lg p-4" style="width: 420px;">
        
        <div class="text-center mb-4">
            <i class="bi bi-person-badge-fill fs-1 text-primary"></i>
            <h3 class="mt-2">Panel pracownika</h3>
            <p class="text-muted">Zaloguj się do systemu CRM</p>
        </div>

        <form action="weryfikuj.php" method="POST">
            <input type="hidden" name="role" value="pracownik">

            <div class="mb-3">
                <label class="form-label">Login</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="login" class="form-control" placeholder="Wpisz login" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Hasło</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="haslo" class="form-control" placeholder="Wpisz hasło" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Zaloguj
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="index.php" class="text-decoration-none text-dark">
                ← Powrót do menu
            </a>
        </div>

    </div>

</div>

</body>
</html>