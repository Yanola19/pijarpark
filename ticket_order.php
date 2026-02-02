<?php
// ticket_order.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Tiket Pijar Park</title>
    <!-- Favicon -->
    <link rel="icon" href="img/logo1.png">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #ffffff;
            padding: 25px 30px;
            width: 380px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            border: none;
            color: #fff;
            font-size: 15px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn:hover {
            background: #43a047;
        }

        .note {
            margin-top: 15px;
            font-size: 13px;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Pesan Tiket Online<br>Pijar Park</h2>

        <form action="ticket_process.php" method="POST">

            <div class="form-group">
                <label>Nama Pemesan</label>
                <input type="text" name="nama_pemesan" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <button type="submit" class="btn">Pesan Tiket</button>

        </form>

        <div class="note">
            Tiket berlaku 24 jam sejak pembelian
        </div>
    </div>
</div>

</body>
</html>
