<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_review = $_GET['id'];

    // Only allow deletion if the user owns the review
    $stmt = $conn->prepare("DELETE FROM review WHERE id = ? AND id_user = ?");
    $stmt->bind_param("ii", $id_review, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        header("Location: review.php");
    } else {
        echo "Gagal menghapus data: " . $conn->error;
    }
    $stmt->close();
} else {
    header("Location: review.php");
}
exit();
?>