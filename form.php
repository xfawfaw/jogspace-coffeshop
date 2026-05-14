<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_menu = $_POST['id_menu'];
    $deskripsi = $_POST['deskripsi'];
    $bintang = $_POST['bintang'];
    $id_user = $_SESSION['user_id'];
    $tanggal = date('Y-m-d');

    if (!empty($id_menu) && !empty($deskripsi) && !empty($bintang)) {
        $stmt = $conn->prepare("INSERT INTO review (id_menu, id_user, deskripsi, bintang, tanggal) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisis", $id_menu, $id_user, $deskripsi, $bintang, $tanggal);

        if ($stmt->execute()) {
            header("Location: review.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Gagal menyimpan data: ' . $conn->error . '</div>';
        }
        $stmt->close();
    } else {
        $message = '<div class="alert alert-warning">Seluruh form wajib diisi!</div>';
    }
}

$menu_result = $conn->query("SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Review - JogSpace</title>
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
                
                <h1 class="display-6 fw-bold mb-4 text-uppercase" style="color: #ff3366;">Tambah Review Menu</h1>
                
                <?= $message ?>

                <form action="form.php" method="POST" class="p-4 border border-dark border-2 bg-white">
                    
                    <div class="mb-3">
                        <label for="id_menu" class="form-label fw-bold small text-uppercase">Nama Menu</label>
                        <select class="form-select border-dark border-2 rounded-0 bg-transparent" id="id_menu" name="id_menu" required>
                            <option value="" selected disabled> Pilih Menu </option>
                            <?php while ($row = $menu_result->fetch_assoc()): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nama']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-bold small text-uppercase">Deskripsi</label>
                        <textarea class="form-control border-dark border-2 rounded-0 bg-transparent" id="deskripsi" name="deskripsi" rows="3" required placeholder="Tuliskan reviewmu di sini..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="bintang" class="form-label fw-bold small text-uppercase">Rating Bintang</label>
                        <select class="form-select border-dark border-2 rounded-0 bg-transparent" id="bintang" name="bintang" required>
                            <option value="" selected disabled> Pilih Bintang </option>
                            <option value="5">⭐⭐⭐⭐⭐ - Luar Biasa</option>
                            <option value="4">⭐⭐⭐⭐ - Sangat Bagus</option>
                            <option value="3">⭐⭐⭐ - Bagus</option>
                            <option value="2">⭐⭐ - Cukup</option>
                            <option value="1">⭐ - Kurang</option>
                        </select>
                    </div>

                    <button type="submit" class="btn custom-btn-cta btn-lg text-uppercase w-100 mb-3">
                        Simpan Review
                    </button>
                    <a href="review.php" class="btn btn-outline-dark btn-lg text-uppercase w-100 rounded-0 border-2 fw-bold">
                        Batal & Kembali
                    </a>

                </form>
            </div>
        </div>
    </div>
</body>
</html>