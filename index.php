<?php
session_start(); 
include 'koneksi/koneksi.php'; 

// --- Proses login ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil input dari form dan bersihkan untuk keamanan
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Query login: cek apakah username dan password cocok di tabel users
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        // Jika ditemukan satu user, ambil datanya
        $user = mysqli_fetch_assoc($result);

        // Simpan data user di session
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Arahkan semua user ke halaman utama
        header("Location:halaman utama/halamanutama.php");
        exit;
    } else {
        // Jika login gagal, tampilkan pesan error
        $error = "Login gagal! Periksa username dan password Anda.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>

    <!-- Font Awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        
        * {
            box-sizing: border-box;
            font-family: Inter, system-ui, Arial;
        }

       body {
    margin: 0;
    background: url('gambar/tobati.png') no-repeat center center fixed;
    background-size: cover;
}


        .wadah {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        
        .kartu {
            background: #ffffff;
            width: 350px;
            padding: 24px;
            margin: 20px;
            border-radius: 14px;
            color: #000000;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }

        
        .gambar {
            width: 120px;
            height: 120px;
            object-fit: cover;
            margin: 0 auto 10px;
            display: block;
            border-radius: 50%;
            border: 2px solid #4c6ef5;
        }

     
        .judul-login {
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            color: #4c6ef5;
            margin-bottom: 20px;
        }

       
        .formulir-masuk label {
            display: block;
            font-size: 13px;
            margin-top: 6px;
        }

      
        .formulir-masuk input {
            width: 100%;
            outline: none;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid black;
            margin-top: 6px;
        }

       
        .input-sandi {
            position: relative;
        }

        .input-sandi input {
            padding-right: 40px;
        
        }

        .tombol-lihat-sandi {
            position: absolute;
            right: 12px;
            margin-top: 3px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #333;
            opacity: 0.8;
        }

     
        .tombol-masuk {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            margin-top: 30px;
            background: #fff;
            color: blue;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid black;
        }

       
        .error-msg {
            color: red;
            font-size: 14px;
            margin-bottom: 8px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="wadah">
        <div class="kartu">
            <img src="gambar/logo.png" alt="login" class="gambar" />
            <div class="judul-login">Selamat Datang di aplikasi Si-Sadap</div>
            <?php if(isset($error)) { echo "<div class='error-msg'>$error</div>"; } ?>

            <!-- Form login -->
            <form action="" method="POST" class="formulir-masuk">
                <label>
                    <i style="margin-right: 7px; font-size: 15px;" class="fa-solid fa-user"></i>
                    Nama Pengguna
                </label>
                <input type="text" name="username" placeholder="nama pengguna" required />

                <label>
                    <i style="margin-right: 2px; font-size: 15px;" class="fa-solid fa-key"></i>
                    Kata Sandi
                </label>
                <div class="input-sandi">
                    <input type="password" id="sandi" name="password" placeholder="kata sandi" required />
                    <i id="tombolLihatSandi" class="fa-solid fa-eye tombol-lihat-sandi"></i>
                </div>

                <button type="submit" class="tombol-masuk">Masuk</button>
            </form>
        </div>
    </div>

    <!-- Script untuk lihat/ sembunyikan password -->
    <script>
        const tombolLihatSandi = document.getElementById("tombolLihatSandi");
        const inputSandi = document.getElementById("sandi");

        tombolLihatSandi.addEventListener("click", () => {
            const tipe = inputSandi.getAttribute("type") === "password" ? "text" : "password";
            inputSandi.setAttribute("type", tipe);
            tombolLihatSandi.classList.toggle("fa-eye");
            tombolLihatSandi.classList.toggle("fa-eye-slash");
        });
    </script>
</body>

</html>