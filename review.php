<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT r.id, m.nama AS nama_menu, r.deskripsi, r.bintang, r.tanggal, u.username 
          FROM review r 
          JOIN menu m ON r.id_menu = m.id 
          JOIN users u ON r.id_user = u.id 
          ORDER BY r.id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Review - JogSpace</title>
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

    <div class="container mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-uppercase" style="color: #ff3366;">Daftar Review</h1>
            <a href="form.php" class="btn custom-btn-cta text-uppercase">Tambah Review</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered border-dark align-middle">
                <thead class="table-dark text-uppercase small">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Menu</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Bintang</th>
                        <th>Tanggal Kunjungan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <?php 
                    $no = 1;
                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td class="text-center fw-bold"><?= $no++ ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($row['nama_menu']) ?><br><small class="text-muted fw-normal">by <?= htmlspecialchars($row['username']) ?></small></td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                        <td class="text-center fs-5"><?= str_repeat('⭐', $row['bintang']) ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td class="text-center">
                            <?php if ($_SESSION['username'] == $row['username']): ?>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning rounded-0 border-dark border-2 fw-bold mb-1">Edit</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger rounded-0 border-dark border-2 fw-bold mb-1" onclick="return confirm('Yakin ingin menghapus review ini?');">Hapus</a>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-0">Read Only</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">Belum ada review. Jadilah yang pertama!</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>