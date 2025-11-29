<?php
session_start();
include 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $plan_id = $_POST['plan_id'];
    $amount  = $_POST['amount'];
    $username = $_SESSION['username'];

    // Ambil data plan
    $stmt = $conn->prepare("SELECT daily_profit, duration_days FROM plans WHERE id = ?");
    $stmt->bind_param("i", $plan_id);
    $stmt->execute();
    $stmt->bind_result($daily_profit, $duration_days);
    $stmt->fetch();
    $stmt->close();

    if (!$daily_profit) {
        die("Plan tidak ditemukan!");
    }

    // Hitung total profit
    $total_profit = ($amount * $daily_profit / 100) * $duration_days;

    // Simpan ke tabel investments
    $stmt = $conn->prepare("
        INSERT INTO investments (username, plan_id, amount, total_profit, status)
        VALUES (?, ?, ?, ?, 'active')
    ");
    $stmt->bind_param("siid", $username, $plan_id, $amount, $total_profit);

    if ($stmt->execute()) {
        header("Location: dashboard.php?investasi_sukses=1");
        exit();
    } else {
        echo "Gagal menyimpan investasi: " . $conn->error;
    }

}
?>
