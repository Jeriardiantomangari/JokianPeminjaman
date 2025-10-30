<?php
include '../koneksi/sidebar.php';
include '../koneksi/koneksi.php';

// --- Inisialisasi default ---
$total_anggota = 0;
$total_pinjaman = 0;
$total_keluar = 0;
$total_masuk = 0;

// --- Total Anggota ---
$result_anggota = mysqli_query($conn, "SELECT COUNT(*) AS total_anggota FROM anggota");
if($result_anggota){
    $row_anggota = mysqli_fetch_assoc($result_anggota);
    $total_anggota = $row_anggota['total_anggota'] ?? 0;
}

// --- Total Peminjaman ---
$result_pinjaman = mysqli_query($conn, "SELECT COUNT(*) AS total_pinjaman FROM pinjaman");
if($result_pinjaman){
    $row_pinjaman = mysqli_fetch_assoc($result_pinjaman);
    $total_pinjaman = $row_pinjaman['total_pinjaman'] ?? 0;
}

// --- Dana Keluar ---
$result_dana_keluar = mysqli_query($conn, "SELECT SUM(nominal) AS total_keluar FROM pinjaman");
if($result_dana_keluar){
    $row_dana_keluar = mysqli_fetch_assoc($result_dana_keluar);
    $total_keluar = $row_dana_keluar['total_keluar'] ?? 0;
}

// --- Dana Masuk ---
$result_dana_masuk = mysqli_query($conn, "SELECT SUM(jumlah) AS total_masuk FROM angsuran");
if($result_dana_masuk){
    $row_dana_masuk = mysqli_fetch_assoc($result_dana_masuk);
    $total_masuk = $row_dana_masuk['total_masuk'] ?? 0;
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.konten-utama {
  margin-left: 250px;
  margin-top: 60px;
  padding: 30px;
  min-height: calc(100vh - 60px);
  background-color: #f9f9f9;
  font-family: Arial, sans-serif;
  width: 100%;
}


.konten-utama h2 { 
  margin-bottom: 30px; 
  color: #333; 
  text-align: center; 
}

/* --- Kartu Dashboard --- */
.dashboard-cards {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
}

.dashboard-card {
  flex: 1 1 calc(50% - 30px);
  max-width:100%;
  min-width: 250px;
  padding: 25px;
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
  margin-bottom:20px;
  margin-right:20px;
}

.dashboard-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 14px rgba(0,0,0,0.15);
}

.dashboard-card h3 { margin-bottom: 15px; color:#555; font-size:20px; }
.dashboard-card p { font-size: 22px; font-weight:bold; color:#007bff; margin-bottom:12px; }
.dashboard-card i { font-size:32px; color:#888; }

/* --- Grafik --- */
.chart-container {
  width: 100%;
  max-width: 700px;
  margin: 0 auto 60px auto;
  background-color: #fff;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}


@media screen and (max-width: 768px) {
  .konten-utama { margin-left:0; padding:20px; width:100%; text-align:center; }
  .dashboard-card { flex: 1 1 100%; max-width:none; }
  .chart-container { width:95%; }

  .dashboard-card {
  margin:auto;
   margin-bottom:20px;
}

}
</style>

<div class="konten-utama">
  <h2>Beranda</h2>

  <div class="dashboard-cards">
    <div class="dashboard-card">
      <h3>Total Anggota</h3>
      <p><?= number_format($total_anggota); ?></p>
      <i class="fa-solid fa-users"></i>
    </div>

    <div class="dashboard-card">
      <h3>Total Peminjaman</h3>
      <p><?= number_format($total_pinjaman); ?></p>
      <i class="fa-solid fa-hand-holding-dollar"></i>
    </div>

    <div class="dashboard-card">
      <h3>Dana Keluar</h3>
      <p>Rp <?= number_format($total_keluar,2,',','.'); ?></p>
      <i class="fa-solid fa-money-bill-transfer"></i>
    </div>

    <div class="dashboard-card">
      <h3>Dana Masuk</h3>
      <p>Rp <?= number_format($total_masuk,2,',','.'); ?></p>
      <i class="fa-solid fa-wallet"></i>
    </div>
  </div>

  <!-- Grafik Pai -->
  <div class="chart-container">
    <canvas id="pieDana"></canvas>
  </div>
</div>

<script>
const ctx = document.getElementById('pieDana').getContext('2d');
const pieDana = new Chart(ctx, {
  type: 'pie',
  data: {
    labels: ['Dana Masuk','Dana Keluar'],
    datasets: [{
      data: [<?= $total_masuk; ?>, <?= $total_keluar; ?>],
      backgroundColor: ['#28a745','#dc3545'],
      borderColor: ['#fff','#fff'],
      borderWidth:2
    }]
  },
  options: {
    responsive:true,
    maintainAspectRatio: false, 
    plugins:{
      legend:{ position:'bottom', labels:{ font:{ size:14 } } },
      tooltip:{ callbacks:{
        label:function(context){
          let value = context.raw;
          return context.label + ': Rp ' + value.toLocaleString('id-ID',{minimumFractionDigits:2});
        }
      }}
    }
  }
});
</script>
