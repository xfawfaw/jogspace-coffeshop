<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: review.php");
    exit();
}

$id_review = $_GET['id'];
$message = '';

// Check if review exists and belongs to the user
$stmt = $conn->prepare("SELECT r.*, m.nama AS nama_menu FROM review r JOIN menu m ON r.id_menu = m.id WHERE r.id = ? AND r.id_user = ?");
$stmt->bind_param("ii", $id_review, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: review.php");
    exit();
}

$review = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $deskripsi = $_POST['deskripsi'];
    $bintang = $_POST['bintang'];

    if (!empty($deskripsi) && !empty($bintang)) {
        $update_stmt = $conn->prepare("UPDATE review SET deskripsi = ?, bintang = ? WHERE id = ?");
        $update_stmt->bind_param("sii", $deskripsi, $bintang, $id_review);

        if ($update_stmt->execute()) {
            header("Location: review.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Gagal mengupdate data: ' . $conn->error . '</div>';
        }
        $update_stmt->close();
    } else {
        $message = '<div class="alert alert-warning">Form deskripsi dan bintang wajib diisi!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Review - JogSpace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar custom-navbar border-bottom border-dark border-2">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-uppercase brand-text" href="index.php">JogSpace</a>
            <div class="d-flex align-items-center">
                <span class="me-3 fw-bold">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="logout.php" class="btn btn-outline-dark rounded-0 border-2 fw-bold text-uppercase">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                
                <h1 class="display-6 fw-bold mb-4 text-uppercase" style="color: #ff3366;">Edit Review</h1>
                
                <?= $message ?>

                <form action="edit.php?id=<?= $id_review ?>" method="POST" class="p-4 border border-dark border-2 bg-white">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Nama Menu</label>
                        <input type="text" class="form-control border-dark border-2 rounded-0 bg-light" value="<?= htmlspecialchars($review['nama_menu']) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-bold small text-uppercase">Deskripsi</label>
                        <textarea class="form-control border-dark border-2 rounded-0 bg-transparent" id="deskripsi" name="deskripsi" rows="3" required><?= htmlspecialchars($review['deskripsi']) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="bintang" class="form-label fw-bold small text-uppercase">Rating Bintang</label>
                        <select class="form-select border-dark border-2 rounded-0 bg-transparent" id="bintang" name="bintang" required>
                            <option value="5" <?= $review['bintang'] == 5 ? 'selected' : '' ?>>⭐⭐⭐⭐⭐ - Luar Biasa</option>
                            <option value="4" <?= $review['bintang'] == 4 ? 'selected' : '' ?>>⭐⭐⭐⭐ - Sangat Bagus</option>
                            <option value="3" <?= $review['bintang'] == 3 ? 'selected' : '' ?>>⭐⭐⭐ - Bagus</option>
                            <option value="2" <?= $review['bintang'] == 2 ? 'selected' : '' ?>>⭐⭐ - Cukup</option>
                            <option value="1" <?= $review['bintang'] == 1 ? 'selected' : '' ?>>⭐ - Kurang</option>
                        </select>
                    </div>

                    <button type="submit" class="btn custom-btn-cta btn-lg text-uppercase w-100 mb-3">
                        Update Review
                    </button>
                    <a href="review.php" class="btn btn-outline-dark btn-lg text-uppercase w-100 rounded-0 border-2 fw-bold">
                        Batal
                    </a>

                </form>
            </div>
        </div>
    </div>
</body>
</html>