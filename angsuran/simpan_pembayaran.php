<?php
include '../koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pinjaman = $_POST['id_pinjaman'];
    $angsuran_ke = $_POST['angsuran_ke'];
    $jumlah_input = $_POST['jumlah'];
    $tanggal_setoran = $_POST['tanggal_setoran'];

    // Bersihkan nilai nominal (hapus titik atau koma)
    $jumlah_bersih = floatval(preg_replace('/[^0-9.]/', '', $jumlah_input));

    // Simpan data ke tabel angsuran
    $query_insert = "INSERT INTO angsuran (id_pinjaman, angsuran_ke, jumlah, tanggal_setoran)
                     VALUES ('$id_pinjaman', '$angsuran_ke', '$jumlah_bersih', '$tanggal_setoran')";
    $insert = mysqli_query($conn, $query_insert);

    if ($insert) {
        // Hitung total semua angsuran yang sudah dibayar
        $result = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) AS total_dibayar 
                                       FROM angsuran WHERE id_pinjaman='$id_pinjaman'");
        $row = mysqli_fetch_assoc($result);
        $total_dibayar = $row['total_dibayar'];

        // Ambil total_bayar dari tabel pinjaman
        $data_pinjaman = mysqli_fetch_assoc(mysqli_query($conn, 
            "SELECT total_bayar FROM pinjaman WHERE id_pinjaman='$id_pinjaman'"));
        $total_bayar = $data_pinjaman['total_bayar'];

        // Hitung sisa pinjaman
        $sisa_pinjaman = $total_bayar - $total_dibayar;

        // Jika sudah lunas, pastikan sisa_pinjaman = 0
        if ($sisa_pinjaman <= 0) {
            $sisa_pinjaman = 0;
            $status = 'LUNAS';
        } else {
            $status = 'BELUM LUNAS';
        }

        // Update sisa pinjaman dan status di tabel pinjaman
        $update = mysqli_query($conn, 
            "UPDATE pinjaman 
             SET sisa_pinjaman='$sisa_pinjaman', status='$status' 
             WHERE id_pinjaman='$id_pinjaman'");

        if ($update) {
            echo "OK";
        } else {
            echo "Gagal update pinjaman: " . mysqli_error($conn);
        }

    } else {
        echo "Gagal menyimpan angsuran: " . mysqli_error($conn);
    }
}
?>