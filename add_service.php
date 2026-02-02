<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Services - Pijar Park</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
          .form-grid {
            display: grid;
            grid-template-columns: repeat (3, 1fr);
            gap: 1.5rem;
            max-width: 1200px; /* atur total lebar form */
            margin: auto;     /* biar form-nya ketengah */
          }

        .form-group {
            display: flex;
            flex-direction: column;
          }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
          }

        .full-width {
            grid-column: span 2;
          }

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
            background: url('img/bg6.jpg') no-repeat center center;
            background-size: cover;
            overflow: hidden;
        }
        .form-wrapper {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 1rem;
        }

        .form-group {
            text-align: left;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 5px;
            color: #fff;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
        }

        textarea {
            resize: none;
        }
        
        .login-container {
            background: rgba(6, 59, 2, 0.2);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 1200px;
        }
        .h1 {
            color: #fff;
            margin-bottom: 1rem;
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
        @media (max-width: 768px) {
          .form-grid {
              grid-template-columns: 1fr; /* jadi 1 kolom di layar kecil */
          }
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
        <div class="h1">
        <h1>ADA TEMPAT BARU YA???</h>
        <br><br>
        </div>
        
        <form action="insert_service.php" method="POST" enctype="multipart/form-data" class="form-grid">
        <div class="form-group">
            <label>Judul:</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Harga (contoh: Rp. 100.000):</label>
            <input type="text" name="price" required>
        </div>

        <div class="form-group full-width">
            <label>Deskripsi:</label>
            <textarea name="description" required></textarea>
        </div>

        <div class="form-group">
            <label>Fasilitas 1:</label>
            <input type="text" name="facility_1">
        </div>

        <div class="form-group">
            <label>Fasilitas 2:</label>
            <input type="text" name="facility_2">
        </div>

        <div class="form-group">
            <label>Link halaman detail (contoh: camping.php):</label>
            <input type="text" name="link">
        </div>

        <div class="form-group">
            <label>Category ID (contoh: camp, jeep, waterpark):</label>
            <input type="text" name="category">
        </div>

        <div class="form-group full-width">
            <label>Gambar:</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <div class="form-group full-width">
            <button type="submit">Simpan</button>
        </div>
    </form>


    </div>
</body>
</html>
