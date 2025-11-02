<?php 
// Ambil nama file PHP saat ini untuk menandai menu aktif
$halaman = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dasbor Admin</title>

  <!-- Font Awesome untuk icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* === Reset & Font Global === */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background-color: #f3f3f3;
      overflow-x: hidden;
    }

    /* === MENU SAMPING === */
    .menu-samping {
      width: 250px;
      background-color: #434546;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 30px;
      color: #fff;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 200;
      border-right: 1px solid black;
      transition: transform 0.3s ease;
    }

    .menu-samping.hidden {
      transform: translateX(-100%);
    }

    /* Foto profil */
    .bagian-foto {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 30px;
      cursor: pointer;
      position: relative;
    }

    .bagian-foto img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #8bc9ff;
      transition: 0.3s;
    }

    .bagian-foto img:hover {
      transform: scale(1.05);
      border-color: #00b4ff;
    }

    /* Menu navigasi */
    .daftar-menu {
      display: flex;
      flex-direction: column;
      width: 100%;
      padding-left: 25px;
      font-weight: 600;
    }

    .daftar-menu a {
      margin-top: 25px;
      text-decoration: none;
      color: #fff;
      display: flex;
      align-items: center;
      transition: 0.3s;
    }

    .daftar-menu a i {
      margin-right: 10px;
      width: 20px;
    }

    .daftar-menu a.active {
      color: #00b4ff;          
      font-weight: 700;       
      transform: translateX(5px);
      transition: 0.3s;
    }

    .daftar-menu a:hover {
      color: #00b4ff;          
      transform: translateX(5px);
      transition: 0.3s;
    }

    /* === MENU ATAS === */
    .menu-atas {
      position: fixed;
      top: 0;
      left: 250px;
      right: 0;
      height: 60px;
      background: #8bc9ff;
      border-bottom: 1px solid #c0c3c6ff;
      display: flex;
      justify-content: flex-end;
      align-items: center;
      padding: 0 10px;
      z-index: 250;
      transition: left 0.3s ease;
    }

    /* Tombol keluar */
    .tombol-keluar {
      background-color: #ff5252;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .tombol-keluar:hover {
      background-color: #d83c3c;
    }

    /* Tombol hamburger */
    .tombol-menu {
      display: none !important;
      font-size: 1.6rem;
      color: #333;
      cursor: pointer;
    }

    /* === MODAL EDIT PROFIL === */
    .kotak-modal {
      display: none;
      position: fixed;
      z-index: 300;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }

    .isi-modal {
      background: white;
      padding: 25px;
      border-radius: 10px;
      width: 350px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      text-align: center;
      position: relative;
    }

    .isi-modal h3 {
      margin-bottom: 20px;
      color: #333;
    }

    .isi-modal input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .isi-modal button {
      margin-top: 10px;
      padding: 10px;
      width: 100%;
      border: none;
      border-radius: 6px;
      background-color: #007bff;
      color: white;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .isi-modal button:hover {
      background-color: #005fc3;
    }

    .tutup-modal {
      position: absolute;
      top: 15px;
      right: 15px;
      font-size: 18px;
      cursor: pointer;
      color: #666;
    }

    .tutup-modal:hover {
      color: black;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      .menu-samping {
        transform: translateX(-100%);
      }

      .bagian-foto {
        margin-top: 80px;
        margin-bottom: 20px;
      }

      .menu-samping.active {
        transform: translateX(0);
      }

      .menu-atas {
        left: 0;
        justify-content: space-between;
      }

      .tombol-menu {
        display: block !important;
      }
    }
  </style>
</head>
<body>

  <!-- MENU SAMPING -->
  <div class="menu-samping" id="menuSamping">
    <div class="bagian-foto" id="tombolProfil">
      <img src="../gambar/tobati.png" alt="Foto Profil" id="gambarProfil">
    </div>

    <!-- Daftar menu navigasi -->
    <div class="daftar-menu">
      <a href="../beranda/beranda.php" class="<?= $halaman == 'beranda.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i> Beranda
      </a>
      <a href="../anggota/anggota.php" class="<?= $halaman == 'anggota.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-users"></i> Data Anggota
      </a>
      <a href="../pinjaman/pinjaman.php" class="<?= $halaman == 'pinjaman.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-hand-holding-dollar"></i> Pinjaman
      </a>
      <a href="../angsuran/angsuran.php" class="<?= $halaman == 'angsuran.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-file-invoice-dollar"></i> Angsuran
      </a>
      <a href="../laporan/laporan.php" class="<?= $halaman == 'laporan.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-file-lines"></i> Laporan
      </a>
        <a href="../pengaturan/pengaturan.php" class="<?= $halaman == 'pengaturan.php' ? 'active' : '' ?>">
        <i class="fa-solid fa-gear"></i> Pengaturan Akun
      </a>
    </div>
  </div>

  <!-- MENU ATAS -->
  <div class="menu-atas">
    <i class="fa-solid fa-bars tombol-menu" id="tombolMenu"></i>
    <button class="tombol-keluar" id="keluar">
      <i class="fa-solid fa-right-from-bracket"></i> Keluar
    </button>
  </div>

  <!-- SCRIPT INTERAKSI -->
  <script>
    const tombolMenu = document.getElementById("tombolMenu");
    const menuSamping = document.getElementById("menuSamping");

    // Toggle sidebar
    tombolMenu.addEventListener("click", () => {
      menuSamping.classList.toggle("active");
    });

    // Klik foto profil menuju halaman utama
    const tombolProfil = document.getElementById("tombolProfil");
    tombolProfil.addEventListener("click", () => {
      window.location.href = "../halaman utama/halamanutama.php"; 
    });

    // Fungsi tombol keluar
  const tombolKeluar = document.getElementById("keluar");
  tombolKeluar.addEventListener("click", () => {
    window.location.href = "../index.php";
  });
  </script>

</body>
</html>
