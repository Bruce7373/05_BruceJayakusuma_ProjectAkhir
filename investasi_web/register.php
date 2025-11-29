<?php
include 'config.php'; 
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // cek duplikasi email / username
    $query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $check = $conn->query($query);

    if ($check->num_rows > 0) {
        $message = "Username atau email sudah terdaftar!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (fullname, username, age, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $fullname, $username, $age, $email, $password);

        if ($stmt->execute()) {
            $message = "Registrasi berhasil! Silakan login.";
        } else {
            $message = "Terjadi kesalahan.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Akun</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container {
            width: 350px; margin: 80px auto; background: white; padding: 25px;
            border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            width: 100%; padding: 10px; background: #007bff;
            color: white; border: none; border-radius: 5px; cursor: pointer;
        }
        .msg { color: red; margin-bottom: 10px; }
        a { text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php if ($message != "") echo "<p class='msg'>$message</p>"; ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="number" name="age" placeholder="Umur" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Daftar</button>
    </form>

    <p style="margin-top:10px;">
        Sudah punya akun? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
