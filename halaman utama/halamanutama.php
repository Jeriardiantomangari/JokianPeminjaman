<?php include '../koneksi/sidebar.php'; ?>

<style>
  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-color: #f5f6fa;
  }

  /* ======== AREA KONTEN ======== */
  .konten-utama {
    position: absolute;
    top: 60px;
    left: 250px;
    right: 0;
    bottom: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    background-color: #f5f6fa;
    overflow: hidden;
  }

  .selamat-datang {
    font-size: 30px;
    font-weight: bold;
    color: #ffffffff;
    margin-bottom: 10px;
    z-index: 2;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
  }

  .subteks {
    font-size: 25px;
    color: #35ecf9ff;
    z-index: 2;
    font-weight: bold;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
  }

  /* ======== HERO IMAGE ======== */
  .wadah-hero {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
  }

  .gambar-hero {
    width: 100%;
    height: 100%;
    background-image: url('../gambar/tobati.png');
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    filter: brightness(0.8);
  }

  /* RESPONSIVE */
  @media (max-width: 768px) {
    .konten-utama {
      left: 0;
      top: 60px;
    }

    .selamat-datang {
      font-size: 20px;
    }

    .subteks {
      font-size: 20px;
    }
  }
</style>

<div class="konten-utama">
  <div class="wadah-hero">
    <div class="gambar-hero"></div>
  </div>
  <h1 class="selamat-datang">Selamat Datang</h1>
  <p class="subteks">DI WEBSITE PENGELOLAAN SIMPAN PINJAM (BANTUAN MODAL USAHA) </p>
  <p class="subteks"> BADAN USAHA MILIK KAMPUNG TOBATI</p>
</div>