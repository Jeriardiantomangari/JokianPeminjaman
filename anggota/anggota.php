<?php 
include '../koneksi/sidebar.php'; 
include '../koneksi/koneksi.php'; 
?>

<!-- CDN jQuery dan DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!--  FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!--  jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<style>
  /* Kontainer utama */
  .konten-utama {
    margin-left: 250px;
    margin-top: 60px;
    padding: 30px;
    min-height: calc(100vh - 60px);
    background-color: #f9f9f9;
    font-family: Arial, sans-serif;
  }

  /* Judul halaman */
  .konten-utama h2 {
    margin-bottom: 20px;
    color: #333;
  }

  /* Tombol aksi */
  .tombol {
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    font-size: 10px;
    transition: 0.3s;
  }

  .tombol:hover {
    opacity: 0.85;
  }

  .tombol-edit {
    background-color: #007bff;
    width: 60px;
    margin-bottom: 3px;
    padding: 6px 10px;
  }

  .tombol-hapus {
    background-color: #dc3545;
    width: 60px;
    padding: 6px 10px;
  }

  .tombol-cetak {
    background-color: #28a745;
    margin-right: 10px;
    padding: 8px 15px;
  }

  .tombol-tambah {
    background-color: #00b4ff;
    margin-bottom: 10px;
    padding: 8px 15px;
  }

  /* Styling DataTables input & select */
  .dataTables_wrapper .dataTables_filter input,
  .dataTables_wrapper .dataTables_length select {
    padding: 6px 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
    margin-bottom: 5px;
  }

  /* Styling tabel agar memenuhi area kosong */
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

  .tabel-anggota tr:hover {
    background-color: #f1f1f1;
  }

  /* === Modal di Tengah === */
  .kotak-modal {
    display: none;
    position: fixed;
    z-index: 300;
    left: 0;
    top: 0;
    width: 100%;
    height: 100vh;
    background: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
  }

  .isi-modal {
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 350px;
    max-width: 90%;
    box-shadow: 0 5px 15px rgba(0, 0, 0, .3);
    text-align: center;
    position: relative;
  }

  .isi-modal h3 {
    margin-bottom: 20px;
  }

  .isi-modal input,
  .isi-modal select {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
  }

  .isi-modal button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 6px;
    background: #007bff;
    color: white;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
  }

  .isi-modal button:hover {
    background: #005fc3;
  }

  .tutup-modal {
    position: absolute;
    top: 15px;
    right: 15px;
    cursor: pointer;
    font-size: 18px;
    color: #666;
  }

  .tutup-modal:hover {
    color: black;
  }

  /* Responsive untuk mobile */
  @media screen and (max-width: 768px) {
    .konten-utama {
      margin-left: 0;
      padding: 20px;
      width: 100%;
      background-color: #f9f9f9;
      text-align: center;
    }

    .konten-utama h2 {
      text-align: center;
    }

    .konten-utama .tombol-cetak,
    .konten-utama .tombol-tambah {
      display: inline-block;
      margin: 5px auto;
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

    .tombol-edit,
    .tombol-hapus {
      width: auto;
      padding: 6px 10px;
      display: inline-block;
      margin: 3px 2px;
    }

  }
</style>

<div class="konten-utama">
  <h2>Data Anggota</h2>

  <button class="tombol tombol-cetak"><i class="fa-solid fa-print"></i> Cetak</button>
  <button class="tombol tombol-tambah" onclick="tambahAnggota()"><i class="fa-solid fa-plus"></i> Tambah</button>

  <table id="tabel-anggota" class="tabel-anggota">
    <thead>
      <tr>
        <th>No.</th>
        <th>No. KTP</th>
        <th>Nama Anggota</th>
        <th>Jenis Kelamin</th>
        <th>Alamat</th>
        <th>No. HP</th>
        <th>Pekerjaan</th>
        <th>Tgl Daftar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no=1;
      $query = mysqli_query($conn,"SELECT * FROM anggota ORDER BY id ASC");
      while($row=mysqli_fetch_assoc($query)) {
      ?>
      <tr>
        <td data-label="No."><?php echo $no++; ?></td>
        <td data-label="No. KTP"><?php echo $row['no_ktp']; ?></td>
        <td data-label="Nama Anggota"><?php echo $row['nama']; ?></td>
        <td data-label="Jenis Kelamin"><?php echo $row['jenis_kelamin']; ?></td>
        <td data-label="Alamat"><?php echo $row['alamat']; ?></td>
        <td data-label="No. HP"><?php echo $row['no_hp']; ?></td>
        <td data-label="Pekerjaan"><?php echo $row['pekerjaan']; ?></td>
        <td data-label="Tgl Daftar"><?php echo date('d-m-Y',strtotime($row['tgl_daftar'])); ?></td>
        <td data-label="Aksi">
          <button class="tombol tombol-edit" onclick="editAnggota(<?php echo $row['id']; ?>)"><i
              class="fa-solid fa-pen-to-square"></i> Edit</button>
          <button class="tombol tombol-hapus" onclick="hapusAnggota(<?php echo $row['id']; ?>)"><i
              class="fa-solid fa-trash"></i> Hapus</button>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<!-- Modal Tambah/Edit -->
<div id="modalAnggota" class="kotak-modal">
  <div class="isi-modal">
    <span class="tutup-modal" onclick="tutupModal()">&times;</span>
    <h3 id="judulModal">Tambah Anggota</h3>
    <form id="formAnggota">
      <input type="hidden" name="id" id="idAnggota">
      <input type="text" name="no_ktp" id="noKTP" placeholder="No. KTP" required>
      <input type="text" name="nama" id="nama" placeholder="Nama Anggota" required>
      <select name="jenis_kelamin" id="jenisKelamin" required>
        <option value="">Pilih Jenis Kelamin</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
      <input type="text" name="alamat" id="alamat" placeholder="Alamat">
      <input type="text" name="no_hp" id="noHP" placeholder="No. HP">
      <input type="text" name="pekerjaan" id="pekerjaan" placeholder="Pekerjaan">
      <input type="date" name="tgl_daftar" id="tglDaftar" required>
      <button type="submit" id="simpanAnggota">Simpan</button>
    </form>
  </div>
</div>

<script>
  $(document).ready(function () {
    $('#tabel-anggota').DataTable({
      "pageLength": 10,
      "lengthMenu": [5, 10, 25, 50],
      "columnDefs": [{
        "orderable": false,
        "targets": 8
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
  });

  function tambahAnggota() {
    $('#formAnggota')[0].reset();
    $('#judulModal').text('Tambah Anggota');
    $('#modalAnggota').css('display', 'flex');
  }

  function editAnggota(id) {
    $.post('proses_anggota.php', {
      aksi: 'ambil',
      id: id
    }, function (data) {
      let obj = JSON.parse(data);
      $('#judulModal').text('Edit Anggota');
      $('#idAnggota').val(obj.id);
      $('#noKTP').val(obj.no_ktp);
      $('#nama').val(obj.nama);
      $('#jenisKelamin').val(obj.jenis_kelamin);
      $('#alamat').val(obj.alamat);
      $('#noHP').val(obj.no_hp);
      $('#pekerjaan').val(obj.pekerjaan);
      $('#tglDaftar').val(obj.tgl_daftar);
      $('#modalAnggota').css('display', 'flex');
    });
  }

  function hapusAnggota(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
      $.post('proses_anggota.php', {
        aksi: 'hapus',
        id: id
      }, function () {
        alert('Data berhasil dihapus!');
        location.reload();
      });
    }
  }

  function tutupModal() {
    $('#modalAnggota').hide();
  }

  $('#formAnggota').submit(function (e) {
    e.preventDefault();
    const id = $('#idAnggota').val();
    const pesan = id ? 'Data berhasil diubah!' : 'Data berhasil ditambahkan!';

    $.post('proses_anggota.php', $(this).serialize(), function () {
      $('#modalAnggota').hide();
      alert(pesan);
      location.reload();
    });
  });


  $('.tombol-cetak').click(function () {
    const {
      jsPDF
    } = window.jspdf;

    // Orientasi: 'portrait' atau 'landscape'
    const doc = new jsPDF({
      orientation: 'potrait',
      unit: 'mm',
      format: 'a4'
    });

    doc.setFontSize(14);
    doc.text("Data Anggota BUMKAM Misyani Tobati", 105, 15, { align: "center" });

    // Ambil header, kecuali kolom Aksi
    let headers = [];
    $('#tabel-anggota thead th').each(function (index) {
      if (index !== 8) headers.push($(this).text()); // kolom 8 = Aksi
    });

    // Ambil isi tabel, kecuali kolom Aksi
    let data = [];
    $('#tabel-anggota tbody tr').each(function () {
      let rowData = [];
      $(this).find('td').each(function (index) {
        if (index !== 8) rowData.push($(this).text());
      });
      data.push(rowData);
    });

    // Tambahkan tabel ke PDF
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
        // Bisa menambahkan nomor halaman
        let pageCount = doc.internal.getNumberOfPages();
        doc.setFontSize(10);
        doc.text(`Halaman ${data.pageNumber} dari ${pageCount}`, data.settings.margin.left, doc.internal
          .pageSize.height - 10);
      }
    });

    doc.save('Data_Anggota.pdf');
  });
</script>