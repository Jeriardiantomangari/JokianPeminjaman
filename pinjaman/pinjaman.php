<?php
include '../koneksi/koneksi.php';
include '../koneksi/sidebar.php';
?>

<!-- CDN jQuery dan DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- jsPDF -->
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

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        padding: 6px 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .tabel-pinjaman {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        table-layout: fixed;
    }

    .tabel-pinjaman th {
        background-color: #8bc9ff;
        color: #333;
        text-align: left;
        padding: 12px 15px;
    }

    .tabel-pinjaman td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
        border-right: 1px solid #ddd;
    }

    .tabel-pinjaman tr:hover {
        background-color: #f1f1f1;
    }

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
        width: 400px;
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
    <h2>Data Pinjaman</h2>
    <button class="tombol tombol-cetak"><i class="fa-solid fa-print"></i> Cetak</button>
    <button class="tombol tombol-tambah" onclick="tambahPinjaman()"><i class="fa-solid fa-plus"></i> Tambah</button>

    <table id="tabel-pinjaman" class="tabel-pinjaman">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Anggota</th>
                <th>Tanggal Pinjaman</th>
                <th>Nominal</th>
                <th>Jangka Waktu</th>
                <th>Bunga</th>
                <th>Total Bayar</th>
                <th>Jumlah Angsuran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no=1;
            $query = mysqli_query($conn,"SELECT p.*, a.nama FROM pinjaman p JOIN anggota a ON p.id_anggota=a.id ORDER BY p.id_pinjaman ASC");
            while($row=mysqli_fetch_assoc($query)){
            ?>
            <tr>
                <td data-label="No."><?php echo $no++; ?></td>
                <td data-label="Nama Anggota"><?php echo $row['nama']; ?></td>
                <td data-label="Tanggal Pinjaman"><?php echo date('d-m-Y',strtotime($row['tanggal_pinjaman'])); ?></td>
                <td data-label="Nominal">Rp.<?php echo number_format($row['nominal'],2,",","."); ?></td>
                <td data-label="Lama Bayar"><?php echo $row['lama_bayar']; ?> Bulan</td>
                <td data-label="Bunga"><?php echo intval($row['bunga']); ?>%</td>
                <td data-label="Total Bayar">Rp.<?php echo number_format($row['total_bayar'],2,",","."); ?></td>
                <td data-label="Jumlah Angsuran">Rp.<?php echo number_format($row['jumlah_angsuran'],2,",","."); ?></td>
                <td data-label="Aksi">
                    <button class="tombol tombol-edit" onclick="editPinjaman(<?php echo $row['id_pinjaman']; ?>)"><i
                            class="fa-solid fa-pen-to-square"></i> Edit</button>
                    <button class="tombol tombol-hapus" onclick="hapusPinjaman(<?php echo $row['id_pinjaman']; ?>)"><i
                            class="fa-solid fa-trash"></i> Hapus</button>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal Pinjaman -->
<div id="modalPinjaman" class="kotak-modal">
    <div class="isi-modal">
        <span class="tutup-modal" onclick="tutupModalPinjaman()">&times;</span>
        <h3 id="judulModalPinjaman">Tambah Pinjaman</h3>
        <form id="formPinjaman">
            <input type="hidden" name="id_pinjaman" id="idPinjaman">
            <select name="id_anggota" id="idAnggota" required>
                <option value="">Pilih Anggota</option>
                <?php
                $query = mysqli_query($conn,"SELECT * FROM anggota ORDER BY nama ASC");
                while($row = mysqli_fetch_assoc($query)){
                    echo "<option value='{$row['id']}'>{$row['nama']}</option>";
                }
                ?>
            </select>
            <input type="date" name="tanggal_pinjaman" id="tanggalPinjaman" required>
            <input type="text" name="nominal_display" id="nominal" placeholder="Nominal Pinjaman" required>
            <input type="text" name="bunga" id="bunga" placeholder="Bunga (%)" required>
            <input type="number" name="lama_bayar" id="lamaBayar" placeholder="Lama Bayar (bulan)" required>

            <!-- hidden untuk dikirim ke PHP -->
            <input type="hidden" name="nominal" id="nominalVal">
            <input type="hidden" name="total_bayar" id="totalBayarVal">
            <input type="hidden" name="jumlah_angsuran" id="jumlahAngsuranVal">

            <input type="text" id="totalBayar" placeholder="Total Bayar" readonly>
            <input type="text" id="jumlahAngsuran" placeholder="Jumlah Angsuran" readonly>
            <button type="submit" id="simpanPinjaman">Simpan</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        // --- Inisialisasi DataTable ---
        var table = $('#tabel-pinjaman').DataTable({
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

        // --- Fungsi Modal ---
        function tutupModalPinjaman() {
            $('#modalPinjaman').hide();
        }
        window.tutupModalPinjaman = tutupModalPinjaman;

        function tambahPinjaman() {
            $('#formPinjaman')[0].reset();
            $('#judulModalPinjaman').text('Tambah Pinjaman');
            $('#modalPinjaman').css('display', 'flex');
        }
        window.tambahPinjaman = tambahPinjaman;

        function editPinjaman(id) {
            $.post('proses_pinjaman.php', {
                aksi: 'ambil',
                id: id
            }, function (data) {
                if (!data) return alert('Data tidak ditemukan!');
                let obj = JSON.parse(data);
                $('#judulModalPinjaman').text('Edit Pinjaman');
                $('#idPinjaman').val(obj.id_pinjaman);
                $('#idAnggota').val(obj.id_anggota);
                $('#tanggalPinjaman').val(obj.tanggal_pinjaman);
                $('#nominal').val(Number(obj.nominal).toLocaleString('id-ID'));
                $('#nominalVal').val(obj.nominal);
                $('#bunga').val(obj.bunga);
                $('#lamaBayar').val(obj.lama_bayar);
                $('#totalBayar').val(Number(obj.total_bayar).toLocaleString('id-ID'));
                $('#totalBayarVal').val(obj.total_bayar);
                $('#jumlahAngsuran').val(Number(obj.jumlah_angsuran).toLocaleString('id-ID'));
                $('#jumlahAngsuranVal').val(obj.jumlah_angsuran);
                $('#modalPinjaman').css('display', 'flex');
            });
        }
        window.editPinjaman = editPinjaman;

        function hapusPinjaman(id) {
            if (confirm('Apakah yakin ingin menghapus data ini?')) {
                $.post('proses_pinjaman.php', {
                    aksi: 'hapus',
                    id: id
                }, function (res) {
                    res = res.trim();
                    if (res == 'success') {
                        location.reload();
                    } else alert('Error: ' + res);
                });
            }
        }
        window.hapusPinjaman = hapusPinjaman;

        // --- Hitung otomatis ---
        function hitungPinjaman() {
            let nominal = parseFloat($('#nominal').val().replace(/\./g, '')) || 0;
            let bunga = parseFloat($('#bunga').val()) || 0;
            let lama = parseInt($('#lamaBayar').val()) || 1;

            let total = nominal + (nominal * bunga / 100);
            let angsuran = total / lama;

            $('#totalBayar').val(total.toLocaleString('id-ID', {
                minimumFractionDigits: 2
            }));
            $('#jumlahAngsuran').val(angsuran.toLocaleString('id-ID', {
                minimumFractionDigits: 2
            }));

            $('#nominalVal').val(nominal);
            $('#totalBayarVal').val(total);
            $('#jumlahAngsuranVal').val(angsuran);
        }
        $('#nominal,#bunga,#lamaBayar').on('input', hitungPinjaman);

        // --- Submit form ---
        $('#formPinjaman').on('submit', function (e) {
            e.preventDefault();
            $.post('proses_pinjaman.php', $(this).serialize(), function (res) {
                res = res.trim();
                if (res == 'success') {
                    alert('Data berhasil disimpan!');
                    $('#modalPinjaman').hide();
                    location.reload();
                } else {
                    alert('Error: ' + res);
                }
            });
        });

        // --- Refresh tabel tanpa reload ---
        function refreshTabel() {
            $.get('fetch_pinjaman.php', function (data) {
                table.clear().draw();
                data.forEach(function (row, index) {
                    table.row.add([
                        index + 1,
                        row.nama,
                        row.tanggal,
                        row.jenis_pinjaman,
                        row.nominal,
                        row.lama_bayar + ' Bulan',
                        row.bunga + '%',
                        row.total_bayar,
                        row.jumlah_angsuran,
                        '<button class="tombol tombol-edit" onclick="editPinjaman(' +
                        row.id_pinjaman +
                        ')"><i class="fa-solid fa-pen-to-square"></i> Edit</button> ' +
                        '<button class="tombol tombol-hapus" onclick="hapusPinjaman(' +
                        row.id_pinjaman +
                        ')"><i class="fa-solid fa-trash"></i> Hapus</button>'
                    ]).draw(false);
                });
            }, 'json');
        }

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
             doc.text("Data Pinjaman BUMKAM Misyani Tobati", 105, 15, { align: "center" });

            let headers = [];
            $('#tabel-pinjaman thead th').each(function (index) {
                if (index !== 8) headers.push($(this).text());
            });

            let data = [];
            $('#tabel-pinjaman tbody tr').each(function () {
                let rowData = [];
                $(this).find('td').each(function (index) {
                    if (index !== 8) rowData.push($(this).text());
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
                    doc.text(`Halaman ${data.pageNumber} dari ${pageCount}`, data.settings
                        .margin.left, doc.internal.pageSize.height - 10);
                }
            });

            doc.save('Data_Pinjaman.pdf');
        });
    });
</script>