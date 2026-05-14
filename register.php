<?php
session_start();
include 'koneksi.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // In a real app, you should hash the password, but the assignment says VARCHAR(50) and simple login, so we might store it as plain text for simplicity per standard basic school assignments unless specified.
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        header("Location: landing.php");
        exit();
    } else {
        $message = '<div class="alert alert-danger">Registrasi gagal: ' . $conn->error . '</div>';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - JogSpace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css"> <!-- Assumes css is moved from ASSESTS/CSS/style.css to css/style.css based on the directory structure provided -->
</head>
<body>

    <nav class="navbar custom-navbar border-bottom border-dark border-2">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-uppercase brand-text" href="index.php">JogSpace</a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                
                <h1 class="display-6 fw-bold mb-4 text-uppercase" style="color: #ff3366;">Register Member</h1>
                
                <?= $message ?>

                <form action="register.php" method="POST" class="p-4 border border-dark border-2 bg-white">
                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold small text-uppercase">Username</label>
                        <input type="text" class="form-control border-dark border-2 rounded-0" id="username" name="username" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold small text-uppercase">Password</label>
                        <input type="password" class="form-control border-dark border-2 rounded-0" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn custom-btn-cta btn-lg text-uppercase w-100">
                        Daftar
                    </button>
                    <div class="mt-3 text-center">
                        Sudah punya akun? <a href="login.php" class="text-dark fw-bold">Login di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>