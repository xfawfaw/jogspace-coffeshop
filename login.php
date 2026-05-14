<?php
session_start();
include 'koneksi.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        header("Location: form.php");
        exit();
    } else {
        $message = '<div class="alert alert-danger">Username atau password salah!</div>';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JogSpace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
                
                <h1 class="display-6 fw-bold mb-4 text-uppercase" style="color: #ff3366;">Login Member</h1>
                
                <?= $message ?>

                <form action="login.php" method="POST" class="p-4 border border-dark border-2 bg-white">
                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold small text-uppercase">Username</label>
                        <input type="text" class="form-control border-dark border-2 rounded-0" id="username" name="username" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-bold small text-uppercase">Password</label>
                        <input type="password" class="form-control border-dark border-2 rounded-0" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn custom-btn-cta btn-lg text-uppercase w-100">
                        Masuk
                    </button>
                    <div class="mt-3 text-center">
                        Belum punya akun? <a href="register.php" class="text-dark fw-bold">Daftar di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>