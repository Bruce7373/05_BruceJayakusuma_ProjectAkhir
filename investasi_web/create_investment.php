<?php
session_start();
include 'config.php';

// Pastikan user login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ambil semua plan investasi
$plans = $conn->query("SELECT * FROM plans ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Investasi Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 420px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        label { font-weight: bold; }
        select, input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #4CAF50;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .back {
            text-align: center;
            margin-top: 15px;
        }
        .back a {
            color: #333;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Buat Investasi Baru</h2>

    <form action="mulai_investasi.php" method="POST">

        <label for="plan_id">Pilih Paket Investasi</label>
        <select name="plan_id" id="plan_id" required>
            <option value="">-- Pilih Paket --</option>
            <?php while ($row = $plans->fetch_assoc()): ?>
                <option value="<?= $row['id']; ?>">
                    <?= $row['name']; ?> - Profit Harian: <?= $row['daily_profit']; ?>% / <?= $row['duration_days']; ?> Hari
                </option>
            <?php endwhile; ?>
        </select>

        <label for="amount">Jumlah Investasi (Rp)</label>
        <input type="number" name="amount" id="amount" placeholder="Minimal Rp 50.000" required>

        <button type="submit">Mulai Investasi</button>
    </form>

    <div class="back">
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </div>

</div>

</body>
</html>
