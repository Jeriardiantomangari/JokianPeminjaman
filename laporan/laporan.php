<?php 
include '../koneksi/sidebar.php'; 
include '../koneksi/koneksi.php'; 
?>

<!-- CDN DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- FontAwesome-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<style>
  /* (CSS sama seperti sebelumnya) */
  .konten-utama {
    margin-left: 250px;
    margin-top: 60px;
    padding: 30px;
    min-height: calc(100vh - 60px);
    background-color: #f9f9f9;
    font-family: Arial, sans-serif;
  }

  .konten-utama h2 {
    margin-bottom: 20px;
    color: #333;
  }

  .dataTables_wrapper .dataTables_filter input,
  .dataTables_wrapper .dataTables_length select {
    padding: 6px 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
    margin-bottom: 5px;
  }

  .tombol {
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    font-size: 12px;
    transition: 0.3s;
    padding: 8px 15px;
  }

  .tombol:hover {
    opacity: 0.85;
  }

  .tombol-cetak {
    background-color: #28a745;
    margin-bottom: 10px;
  }

  .tabel-laporan {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    table-layout: fixed;
  }

  .tabel-laporan th {
    background-color: #8bc9ff;
    color: #333;
    text-align: left;
    padding: 12px 15px;
  }

  .tabel-laporan td {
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

    .tabel-laporan,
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

<?php
// --- Update status otomatis ---
mysqli_query($conn, "
    UPDATE pinjaman p
    LEFT JOIN (
        SELECT id_pinjaman, IFNULL(SUM(jumlah),0) AS total_terbayar
        FROM angsuran
        GROUP BY id_pinjaman
    ) a ON p.id_pinjaman = a.id_pinjaman
    SET p.status = CASE 
        WHEN (p.total_bayar - IFNULL(a.total_terbayar,0)) <= 0 THEN 'LUNAS'
        ELSE 'BELUM LUNAS'
    END
");
?>

<div class="konten-utama">
  <h2>Laporan Pinjaman dan Angsuran</h2>
<label for="bulan">Bulan:</label>
<select id="bulan" style="padding:5px; border-radius:5px; margin-right:10px;">
  <option value="">Semua Bulan</option>
  <option value="-01-">Januari</option>
  <option value="-02-">Februari</option>
  <option value="-03-">Maret</option>
  <option value="-04-">April</option>
  <option value="-05-">Mei</option>
  <option value="-06-">Juni</option>
  <option value="-07-">Juli</option>
  <option value="-08-">Agustus</option>
  <option value="-09-">September</option>
  <option value="-10-">Oktober</option>
  <option value="-11-">November</option>
  <option value="-12-">Desember</option>
</select>

<label for="tahun">Tahun:</label>
<select id="tahun" style="padding:5px; border-radius:5px; margin-right:10px;">
  <option value="">Semua Tahun</option>
  <?php
    for ($i = 2025; $i <= 2050; $i++) {
        echo "<option value='$i'>$i</option>";
    }
  ?>
</select>
</select>

  <button class="tombol tombol-cetak"><i class="fa-solid fa-print"></i> Cetak PDF</button>

  <table id="tabel-laporan" class="tabel-laporan">
    <thead>
      <tr>
        <th>No.</th>
        <th>Nama Anggota</th>
        <th>Tanggal Pinjam</th>
        <th>Nominal Pinjaman</th>
        <th>Jangka Waktu</th>
        <th>Bunga</th>
        <th>Total Bayar</th>
        <th>Jumlah Angsuran</th>
        <th>Sisa Pinjaman</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = mysqli_query($conn, "
        SELECT p.*, a.nama,
        IFNULL(p.total_bayar - (SELECT SUM(jumlah) FROM angsuran WHERE id_pinjaman = p.id_pinjaman), p.total_bayar) AS sisa
        FROM pinjaman p
        JOIN anggota a ON p.id_anggota = a.id
        ORDER BY p.id_pinjaman ASC
      ");
      while ($row = mysqli_fetch_assoc($query)) {
          $status_pinjaman = strtoupper($row['status'] ?? 'BELUM LUNAS');
          $warna_status = ($status_pinjaman === 'LUNAS') ? 'status-lunas' : 'status-belum';
      ?>
      <tr>
        <td data-label="No."><?= $no++; ?></td>
        <td data-label="Nama Anggota"><?= htmlspecialchars($row['nama']); ?></td>
        <td data-label="Tanggal Pinjam"><?= date('d-m-Y', strtotime($row['tanggal_pinjaman'])); ?></td>
        <td data-label="Nominal">Rp <?= number_format($row['nominal'], 2, ',', '.'); ?></td>
        <td data-label="Lama Bayar"><?= $row['lama_bayar']; ?> Bulan</td>
        <td data-label="Bunga"><?= $row['bunga']; ?>%</td>
        <td data-label="Total Bayar">Rp <?= number_format($row['total_bayar'], 2, ',', '.'); ?></td>
        <td data-label="Jumlah Angsuran">Rp <?= number_format($row['jumlah_angsuran'], 2, ',', '.'); ?></td>
        <td data-label="Sisa Pinjaman">Rp <?= number_format($row['sisa'], 2, ',', '.'); ?></td>
        <td data-label="Status"><span class="<?= $warna_status; ?>"><?= $status_pinjaman; ?></span></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<script>
  $(document).ready(function () {
    $('#tabel-laporan').DataTable({
      "pageLength": 10,
      "lengthMenu": [5, 10, 25, 50],
      "columnDefs": [{
        "orderable": false,
        "targets": 9
      }],
      "language": {
        "decimal": "",
        "emptyTable": "Tidak ada data tersedia",
        "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
        "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
        "infoFiltered": "(disaring dari _MAX_ data total)",
        "lengthMenu": "Tampilkan _MENU_ data",
        "loadingRecords": "Memuat...",
        "processing": "Sedang diproses...",
        "search": "Cari:",
        "zeroRecords": "Tidak ditemukan data yang sesuai",
        "paginate": {
          "first": "Pertama",
          "last": "Terakhir",
          "next": "Berikutnya",
          "previous": "Sebelumnya"
        }
      }
    });

$('.tombol-cetak').click(function () {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({
    orientation: 'portrait',
    unit: 'mm',
    format: 'a4'
  });

  doc.setFontSize(14);
  doc.setFont("helvetica", "bold");

  // Ambil bulan & tahun dari dropdown
  const bulanDipilih = $('#bulan').val();
  const tahunDipilih = $('#tahun').val();

  // Judul laporan
  const pageWidth = doc.internal.pageSize.getWidth();
  let title = "Laporan Pinjaman dan Angsuran BUMKAM Misyani Tobati";
  if (bulanDipilih || tahunDipilih) {
    title += " ("; 
    if (bulanDipilih) title += $('#bulan option:selected').text();
    if (bulanDipilih && tahunDipilih) title += " ";
    if (tahunDipilih) title += tahunDipilih;
    title += ")";
  }
  const textWidth = doc.getTextWidth(title);
  const textX = (pageWidth - textWidth) / 2;
  doc.text(title, textX, 15);

  // Ambil header tabel
  let headers = [];
  $('#tabel-laporan thead th').each(function (index) {
    headers.push($(this).text());
  });

  // Ambil isi tabel yang sesuai bulan & tahun
  let data = [];
  $('#tabel-laporan tbody tr').each(function () {
    let tanggalPinjam = $(this).find('td:eq(2)').text(); // Kolom tanggal
    let ambilTahun = tanggalPinjam.split('-')[2]; // Ambil tahun dari format d-m-Y
    if (
      (!bulanDipilih || tanggalPinjam.includes(bulanDipilih)) &&
      (!tahunDipilih || ambilTahun === tahunDipilih)
    ) {
      let rowData = [];
      $(this).find('td').each(function () {
        rowData.push($(this).text());
      });
      data.push(rowData);
    }
  });

  // Jika tidak ada data yang cocok
  if (data.length === 0) {
    alert("Tidak ada data untuk bulan/tahun yang dipilih!");
    return;
  }

  // Buat tabel di PDF
  doc.autoTable({
    head: [headers],
    body: data,
    startY: 25,
    theme: 'grid',
    headStyles: {
      fillColor: [139, 201, 255],
      textColor: 20
    },
    styles: { fontSize: 10 },
    margin: { top: 20 },
    didDrawPage: function (data) {
      let pageCount = doc.internal.getNumberOfPages();
      doc.setFontSize(10);
      doc.text(
        `Halaman ${data.pageNumber} dari ${pageCount}`,
        data.settings.margin.left,
        doc.internal.pageSize.height - 10
      );
    }
  });

  doc.save(`Laporan_Pinjaman_${bulanDipilih || 'semua'}_${tahunDipilih || 'semua'}.pdf`);
});

    window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
        location.reload();
      }
    });
  });
</script>