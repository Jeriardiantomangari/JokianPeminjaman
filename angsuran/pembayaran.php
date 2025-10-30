<?php 
include '../koneksi/sidebar.php'; 
include '../koneksi/koneksi.php';

$id_pinjaman = $_GET['id_pinjaman'] ?? 0;

// Ambil data pinjaman beserta nama anggota
$pinjaman_query = mysqli_query($conn, "
    SELECT p.*, a.nama 
    FROM pinjaman p 
    JOIN anggota a ON p.id_anggota = a.id 
    WHERE p.id_pinjaman = $id_pinjaman
");
$pinjaman = mysqli_fetch_assoc($pinjaman_query);

if (!$pinjaman) {
    echo "<h3>Data pinjaman tidak ditemukan.</h3>";
    exit;
}

$lama_bayar = $pinjaman['lama_bayar'];
$jumlah_angsuran = $pinjaman['jumlah_angsuran']; 
$nama_anggota = $pinjaman['nama'];
$tanggal_pinjaman = $pinjaman['tanggal_pinjaman'];
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  /* --- Kontainer utama --- */
  .konten-utama {
    margin-left: 250px;
    margin-top: 60px;
    padding: 30px;
    min-height: calc(100vh - 60px);
    background-color: #f9f9f9;
    font-family: Arial, sans-serif;
  }

  .konten-utama h2 {
    margin-bottom: 15px;
    color: #333;
  }

  .konten-utama p {
    margin: 5px 0 15px 0;
    font-size: 16px;
    color: #000;
    padding: 8px 10px;
    border-radius: 5px;
    background-color: #8bc9ff;
    box-sizing: border-box;
  }

  .tombol {
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    font-size: 12px;
    transition: 0.3s;
    margin-right: 5px;
  }

  .tombol:hover {
    opacity: 0.85;
  }

  .tombol-bayar {
    background-color: #007bff;
    width: 80px;
    margin-bottom: 3px;
    padding: 6px 10px;
  }

  .tombol-selesai {
    background-color: #28a745 !important;
  }

  .tombol-kembali {
    background-color: #dc3545;
    margin-bottom: 15px;
    padding: 8px 15px;
  }

  .tombol-cetak {
    background-color: #28a745;
    margin-left: 10px;
    margin-bottom: 15px;
    padding: 8px 15px;
  }
.tabel-anggota {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    table-layout: fixed;
  }

  .tabel-anggota th {
    background-color: #8bc9ff;
    color: #333;
    text-align: left;
    padding: 12px 15px;
  }

  .tabel-anggota td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    border-right: 1px solid #ddd;
  }

  .status-lunas {
    color: green;
    font-weight: bold;
  }

  .status-belum {
    color: red;
    font-weight: bold;
  }

  @media screen and (max-width: 768px) {
    .konten-utama {
      margin-left: 0;
      padding: 20px;
      width: 100%;
      background-color: #f9f9f9;
      text-align: center;
    }

    .tabel-anggota,
    thead,
    tbody,
    th,
    td,
    tr {
      display: block;
    }

    thead tr {
      display: none;
    }

    tr {
      margin-bottom: 15px;
      border-bottom: 2px solid #000;
    }

    td {
      text-align: right;
      padding-left: 50%;
      position: relative;
    }

    td::before {
      content: attr(data-label);
      position: absolute;
      left: 15px;
      width: 45%;
      font-weight: bold;
      text-align: left;
    }
  }
</style>

<div class="konten-utama">
  <h2>Data Pembayaran Angsuran</h2>
  <p><strong>Nama Peminjam : <?= htmlspecialchars($nama_anggota); ?></strong></p>
  <p><strong>Tanggal Pinjaman : <?= htmlspecialchars($tanggal_pinjaman); ?></strong></p>

  <button class="tombol tombol-kembali" id="btnKembali"><i class="fa-solid fa-arrow-left"></i> Kembali</button>
  <button class="tombol tombol-cetak" id="btnCetak"><i class="fa-solid fa-print"></i> Cetak</button>

  <table id="tabel-angsuran" class="tabel-anggota">
    <thead>
      <tr>
        <th>Setoran Ke</th>
        <th>Jumlah Angsuran</th>
        <th>Tanggal Setoran</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $angsuran_terbayar = mysqli_query($conn, "SELECT angsuran_ke, jumlah, tanggal_setoran FROM angsuran WHERE id_pinjaman=$id_pinjaman");
      $angsuran_sudah = [];
      $angsuran_data = [];
      while ($r = mysqli_fetch_assoc($angsuran_terbayar)) {
        $angsuran_sudah[] = $r['angsuran_ke'];
        $angsuran_data[$r['angsuran_ke']] = $r;
      }

      for ($i = 1; $i <= $lama_bayar; $i++):
        $selesai = in_array($i, $angsuran_sudah);
        $jumlah_val = $selesai ? number_format($angsuran_data[$i]['jumlah'],2,',','.') : number_format($jumlah_angsuran,2,',','.');
        $tanggal_val = $selesai ? $angsuran_data[$i]['tanggal_setoran'] : '';
      ?>
      <tr id="row<?= $i; ?>">
        <td data-label="Setoran Ke"><?= $i; ?></td>
        <td data-label="Jumlah Angsuran"><input type="text" id="angsuran<?= $i; ?>" value="Rp <?= $jumlah_val; ?>"
            readonly <?= $selesai ? 'disabled' : ''; ?>></td>
        <td data-label="Tanggal Setoran"><input type="date" id="tanggal<?= $i; ?>" value="<?= $tanggal_val; ?>"
            <?= $selesai ? 'disabled' : ''; ?>></td>
        <td data-label="Aksi">
          <button class="tombol tombol-bayar <?= $selesai ? 'tombol-selesai' : ''; ?>" id="btnBayar<?= $i; ?>"
            onclick="bayarAngsuran(<?= $i; ?>)" <?= $selesai ? 'disabled' : ''; ?>>
            <?= $selesai ? '<i class="fa-solid fa-check"></i> Selesai' : '<i class="fa-solid fa-money-bill-wave"></i> Bayar'; ?>
          </button>
        </td>
      </tr>
      <?php endfor; ?>
    </tbody>
  </table>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
  document.getElementById('btnKembali').addEventListener('click', () => window.history.back());

  function bayarAngsuran(setoranKe) {
    const jumlah = "<?= $jumlah_angsuran; ?>";
    const tanggal = document.getElementById(`tanggal${setoranKe}`).value;
    const tombol = document.getElementById(`btnBayar${setoranKe}`);
    if (!tanggal) {
      alert("Pilih tanggal setoran terlebih dahulu!");
      return;
    }

    fetch('simpan_pembayaran.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `id_pinjaman=<?= $id_pinjaman; ?>&angsuran_ke=${setoranKe}&jumlah=${jumlah}&tanggal_setoran=${tanggal}`
      })
      .then(res => res.text())
      .then(res => {
        if (res.trim() === "OK") {
          tombol.classList.add('tombol-selesai');
          tombol.innerHTML = '<i class="fa-solid fa-check"></i> Selesai';
          tombol.disabled = true;
          document.getElementById(`tanggal${setoranKe}`).disabled = true;
          document.getElementById(`angsuran${setoranKe}`).value = "Rp " + parseFloat(jumlah).toLocaleString('id-ID', {
            minimumFractionDigits: 2
          });
        } else {
          alert(res);
        }
      })
      .catch(err => alert("Error: " + err));
  }
// Cetak PDF
document.getElementById('btnCetak').addEventListener('click', () => {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({
    orientation: 'portrait',
    unit: 'mm',
    format: 'a4'
  });

  // ====== Judul Tengah ======
  doc.setFontSize(14);
  doc.setFont("helvetica", "bold");
  const pageWidth = doc.internal.pageSize.getWidth();
  const title = "Data Pembayaran Angsuran";
  const textWidth = doc.getTextWidth(title);
  const textX = (pageWidth - textWidth) / 2;
  doc.text(title, textX, 15); // judul di tengah

  // ====== Subjudul kiri ======
  doc.setFontSize(12);
  doc.setFont("helvetica", "normal");
  doc.text("Nama Peminjam : <?= addslashes($nama_anggota); ?>", 14, 25);
  doc.text("Tanggal Pinjaman : <?= $tanggal_pinjaman; ?>", 14, 32);

  // ====== Ambil data tabel ======
  let headers = ["Setoran Ke", "Jumlah Angsuran", "Tanggal Setoran"];
  let data = [];
  document.querySelectorAll("#tabel-angsuran tbody tr").forEach(row => {
    let rowData = [];
    rowData.push(row.querySelector("td:nth-child(1)").innerText);
    rowData.push(row.querySelector("td:nth-child(2) input").value);
    rowData.push(row.querySelector("td:nth-child(3) input").value || "-");
    data.push(rowData);
  });

  // ====== Tabel ======
  doc.autoTable({
    head: [headers],
    body: data,
    startY: 40, 
    theme: 'grid',
    headStyles: {
      fillColor: [139, 201, 255],
      textColor: 20
    },
    styles: {
      fontSize: 10
    },
    didDrawPage: function (data) {
      // Nomor halaman di bawah
      let pageCount = doc.internal.getNumberOfPages();
      doc.setFontSize(10);
      doc.text(
        `Halaman ${data.pageNumber} dari ${pageCount}`,
        data.settings.margin.left,
        doc.internal.pageSize.height - 10
      );
    }
  });

  // ====== Simpan PDF ======
  doc.save('Data_Pembayaran_Angsuran.pdf');
});

</script>