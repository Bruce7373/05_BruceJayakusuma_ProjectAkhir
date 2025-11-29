<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Pastikan request adalah POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Akses tidak valid.");
}

$plan_id = $_POST['plan_id'];
$amount  = $_POST['amount'];

// Ambil data plan
$stmt = $conn->prepare("SELECT daily_profit, duration_days FROM plans WHERE id = ?");
$stmt->bind_param("i", $plan_id);
$stmt->execute();
$stmt->bind_result($daily_profit, $duration_days);
$stmt->fetch();
$stmt->close();

// Hitung total profit
$total_profit = ($amount * $daily_profit / 100) * $duration_days;

// Simpan investasi baru
$stmt = $conn->prepare("
    INSERT INTO investments (user_id, plan_id, amount, total_profit, status, started_at)
    VALUES (?, ?, ?, ?, 'active', NOW())
");
$stmt->bind_param("iiid", $user_id, $plan_id, $amount, $total_profit);

if ($stmt->execute()) {
    header("Location: dashboard.php?success=1");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
