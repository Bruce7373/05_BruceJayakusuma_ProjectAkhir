<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$u = $conn->query("SELECT fullname, username, email FROM users WHERE id = $user_id");
$user = $u->fetch_assoc();

// Total investasi aktif
$qActive = $conn->query("
    SELECT SUM(amount) AS total 
    FROM investments 
    WHERE user_id = $user_id AND status = 'active'
");
$active = $qActive->fetch_assoc();

// Ambil list plan
$plans = $conn->query("SELECT * FROM plans");

// Ambil riwayat investasi
$history = $conn->query("
    SELECT investments.*, plans.name AS plan_name
    FROM investments
    LEFT JOIN plans ON investments.plan_id = plans.id
    WHERE investments.user_id = $user_id
    ORDER BY investments.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .box { background: white; padding: 20px; border-radius: 10px; max-width: 700px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #eee; }
        input, select, button { width: 100%; padding: 10px; margin-top: 10px; }
        button { background: black; color: white; border: none; cursor: pointer; border-radius: 8px; }
        .logout { background: #c62828; }
    </style>
</head>
<body>

<div class="box">

    <h2>Selamat Datang, <?= $user['fullname'] ?></h2>
    <p><strong>Email:</strong> <?= $user['email'] ?></p>
    <p><strong>Username:</strong> <?= $user['username'] ?></p>

    <hr>

    <h3>Total Investasi Aktif</h3>
    <p style="font-size: 22px; font-weight: bold;">
        Rp <?= number_format($active['total'] ?? 0, 2) ?>
    </p>

    <a href="logout.php">
        <button class="logout">Logout</button>
    </a>

    <hr>

    <h3>Buat Investasi Baru</h3>

    <form action="proses_investasi.php" method="POST">

        <label>Pilih Plan</label>
        <select name="plan_id" required>
            <option value="">-- Pilih Plan --</option>
            <?php while($p = $plans->fetch_assoc()): ?>
                <option value="<?= $p['id'] ?>">
                    <?= $p['name'] ?> (<?= $p['daily_profit'] ?>% / hari, <?= $p['duration_days'] ?> hari)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Jumlah Investasi</label>
        <input type="number" name="amount" min="10000" required>

        <button type="submit">Mulai Investasi</button>
    </form>

    <hr>

    <h3>Riwayat Investasi</h3>

    <table>
        <tr>
            <th>Plan</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Tanggal Mulai</th>
        </tr>

        <?php if ($history->num_rows > 0): ?>
            <?php while($row = $history->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['plan_name'] ?></td>
                    <td>Rp <?= number_format($row['amount'], 2) ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['started_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align:center;">Belum ada investasi</td></tr>
        <?php endif; ?>
    </table>

</div>

</body>
</html>
