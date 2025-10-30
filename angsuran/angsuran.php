<?php 
include '../koneksi/sidebar.php'; 
include '../koneksi/koneksi.php'; 
?>

<!-- CDN DataTables-->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!--  FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!--  jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<style>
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

  .tombol-edit {
    background-color: #007bff;
  }

  .tombol-cetak {
    background-color: #28a745;
    margin-bottom: 10px;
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
  <h2>Data Angsuran</h2>

  <table id="tabel-angsuran" class="tabel-anggota">
    <thead>
      <tr>
        <th>No.</th>
        <th>Nama Anggota</th>
        <th>Nominal Pinjaman</th>
        <th>Jangka Waktu</th>
        <th>Bunga</th>
        <th>Total Bayar</th>
        <th>Jumlah Angsuran</th>
        <th>Sisa Pinjaman</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = mysqli_query($conn, "
        SELECT p.*, a.nama 
        FROM pinjaman p
        JOIN anggota a ON p.id_anggota = a.id
      ");
      while ($row = mysqli_fetch_assoc($query)) {
          $status_pinjaman = strtoupper($row['status'] ?? 'BELUM LUNAS');
          $warna_status = ($status_pinjaman === 'LUNAS') ? 'status-lunas' : 'status-belum';
      ?>
      <tr>
        <td data-label="No."><?= $no++; ?></td>
        <td data-label="Nama Anggota"><?= htmlspecialchars($row['nama']); ?></td>
        <td data-label="Nominal">Rp <?= number_format($row['nominal'], 2, ',', '.'); ?></td>
        <td data-label="Lama Bayar"><?= $row['lama_bayar']; ?> Bulan</td>
        <td data-label="Bunga"><?= $row['bunga']; ?>%</td>
        <td data-label="Total Bayar">Rp <?= number_format($row['total_bayar'], 2, ',', '.'); ?></td>
        <td data-label="Jumlah Angsuran">Rp <?= number_format($row['jumlah_angsuran'], 2, ',', '.'); ?></td>
        <td data-label="Sisa Pinjaman">Rp <?= number_format($row['sisa_pinjaman'], 2, ',', '.'); ?></td>
        <td data-label="Status"><span class="<?= $warna_status; ?>"><?= $status_pinjaman; ?></span></td>
        <td data-label="Aksi">
          <button class="tombol tombol-edit" onclick="bukaDetail(<?= $row['id_pinjaman']; ?>)">
            <i class="fa-solid fa-pen-to-square"></i> Detail
          </button>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<script>
  function bukaDetail(id_pinjaman) {
    window.location.href = `pembayaran.php?id_pinjaman=${id_pinjaman}`;
  }

  $(document).ready(function () {
    // --- Inisialisasi DataTable ---
    var table = $('#tabel-angsuran').DataTable({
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

    // Reload halaman saat kembali dari halaman detail
    window.addEventListener('pageshow', function (event) {
      if (event.persisted || window.performance && window.performance.getEntriesByType("navigation")[0].type ===
        "back_forward") {
        // Reload halaman jika user kembali dari halaman lain
        location.reload();
      }
    });
    // --- Cetak PDF ---
    $('.tombol-cetak').click(function () {
      const {
        jsPDF
      } = window.jspdf;
      const doc = new jsPDF({
        orientation: 'potrait',
        unit: 'mm',
        format: 'a4'
      });
      doc.setFontSize(14);
      doc.text("Data Angsuran BUMKAM Misyani Tobati", 14, 15);

      let headers = [];
      $('#tabel-angsuran thead th').each(function (index) {
        if (index !== 9) headers.push($(this).text());
      });

      let data = [];
      $('#tabel-angsuran tbody tr').each(function () {
        let rowData = [];
        $(this).find('td').each(function (index) {
          if (index !== 9) rowData.push($(this).text());
        });
        data.push(rowData);
      });

      doc.autoTable({
        head: [headers],
        body: data,
        startY: 20,
        theme: 'grid',
        headStyles: {
          fillColor: [139, 201, 255],
          textColor: 20
        },
        styles: {
          fontSize: 10
        },
        margin: {
          top: 20
        },
        didDrawPage: function (data) {
          let pageCount = doc.internal.getNumberOfPages();
          doc.setFontSize(10);
          doc.text(`Halaman ${data.pageNumber} dari ${pageCount}`, data.settings.margin.left, doc.internal
            .pageSize.height - 10);
        }
      });

      doc.save('Data_Angsuran.pdf');
    });
  });
</script>