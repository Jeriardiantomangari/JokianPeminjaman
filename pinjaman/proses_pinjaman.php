<?php include '../koneksi/koneksi.php';
$aksi=$_POST['aksi'] ?? '';

if($aksi=='ambil') {
    $id=$_POST['id'];
    $query=mysqli_query($conn, "SELECT * FROM pinjaman WHERE id_pinjaman='$id'");
    $data=mysqli_fetch_assoc($query);
    echo json_encode($data);
    exit;
}

elseif($aksi=='hapus') {
    $id=$_POST['id'];

    if(mysqli_query($conn, "DELETE FROM pinjaman WHERE id_pinjaman='$id'")) {
        echo "success";
    }

    else echo mysqli_error($conn);
    exit;
}

else {
    $id_pinjaman=$_POST['id_pinjaman'] ?? '';
    $id_anggota=$_POST['id_anggota'];
    $tanggal_pinjaman=$_POST['tanggal_pinjaman'];
    $nominal=floatval($_POST['nominal']);
    $bunga=floatval($_POST['bunga']);
    $lama_bayar=intval($_POST['lama_bayar']);
    $total_bayar=floatval($_POST['total_bayar']);
    $jumlah_angsuran=floatval($_POST['jumlah_angsuran']);

    //  Tambahan logika: sisa_pinjaman diisi sama dengan total_bayar
    $sisa_pinjaman=$total_bayar;

    if($id_pinjaman=='') {
        $sql="INSERT INTO pinjaman (id_anggota,tanggal_pinjaman,nominal,lama_bayar,bunga,total_bayar,jumlah_angsuran,sisa_pinjaman)
VALUES ('$id_anggota', '$tanggal_pinjaman','$nominal', '$lama_bayar', '$bunga', '$total_bayar', '$jumlah_angsuran', '$sisa_pinjaman')";

    }

    else {
        $sql="UPDATE pinjaman SET 
        id_anggota='$id_anggota',
        tanggal_pinjaman='$tanggal_pinjaman',
        nominal='$nominal',
        lama_bayar='$lama_bayar',
        bunga='$bunga',
        total_bayar='$total_bayar',
        jumlah_angsuran='$jumlah_angsuran',
        sisa_pinjaman='$sisa_pinjaman'
        WHERE id_pinjaman='$id_pinjaman'";

    }

    if(mysqli_query($conn, $sql)) echo "success";
    else echo mysqli_error($conn);
    exit;
}

?>