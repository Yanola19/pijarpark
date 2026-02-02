<?php
session_start();
require_once __DIR__ . '/db_admin.php'; // Pastikan koneksi database

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
    $role = 0; // Default: bukan admin

    // Cek apakah username sudah ada
    $stmt = $conn->prepare("SELECT id FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // Simpan user baru ke database
        $stmt = $conn->prepare("INSERT INTO admin (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $username, $password, $role);

        if ($stmt->execute()) {
            // Jika berhasil, tampilkan notifikasi & redirect ke index.php
            echo "<script>alert('Akun berhasil dibuat! Anda akan diarahkan ke halaman utama.'); window.location.href='index.php';</script>";
            exit();
        } else {
            $error = "Pendaftaran gagal. Coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pijar Park</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('img/pijarspot.jpg') no-repeat center center;
            background-size: cover;
            overflow: hidden;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 350px;
        }
        .login-container h2 {
            color: #fff;
            margin-bottom: 1rem;
        }
        .login-container input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 5px;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #555;
        }
        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #ff9f1a;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #ff7b00;
        }
        p {
            color: #fff;
            margin-top: 1rem;
        }
        .bubbles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            top: 0;
            left: 0;
        }
        .bubbles span {
            position: absolute;
            bottom: -100px;
            width: 20px;
            height: 20px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: rise 10s infinite;
        }
        @keyframes rise {
            0% {
                transform: translateY(0);
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh);
                opacity: 0;
            }
        }
    </style>
    <link rel="icon" href="img/logo1.png">
</head>
<body>
    <div class="bubbles">
        <span style="left: 10%; animation-duration: 12s; width: 15px; height: 15px;"></span>
        <span style="left: 20%; animation-duration: 15s; width: 25px; height: 25px;"></span>
        <span style="left: 40%; animation-duration: 10s; width: 10px; height: 10px;"></span>
        <span style="left: 60%; animation-duration: 14s; width: 20px; height: 20px;"></span>
        <span style="left: 80%; animation-duration: 16s; width: 30px; height: 30px;"></span>
    </div>
    <div class="login-container">
        <h2>Daftar</h2>
        <?php if (!empty($error)): ?>
            <script>
                alert("<?php echo $error; ?>");
            </script>
        <?php endif; ?>
        
        <form action="register.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()">
                    <i id="eye-icon" class="fa fa-eye"></i>
                </span>
            </div>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="login.php" style="color: #ffdd57;">Masuk</a></p>
    </div>
    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var eyeIcon = document.getElementById("eye-icon");
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
</body>
</html>