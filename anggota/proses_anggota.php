<?php
include '../koneksi/koneksi.php';

$aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';

if($aksi == 'ambil'){
    $id = $_POST['id'];
    $q = mysqli_query($conn,"SELECT * FROM anggota WHERE id=$id");
    echo json_encode(mysqli_fetch_assoc($q));
}
elseif($aksi == 'hapus'){
    $id = $_POST['id'];
    mysqli_query($conn,"DELETE FROM anggota WHERE id=$id");
}
else{
    $id = $_POST['id'];
    $no_ktp = $_POST['no_ktp'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $pekerjaan = $_POST['pekerjaan'];
    $tgl_daftar = $_POST['tgl_daftar'];

    if($id){ // Edit
        mysqli_query($conn,"UPDATE anggota SET no_ktp='$no_ktp', nama='$nama', jenis_kelamin='$jenis_kelamin', alamat='$alamat', no_hp='$no_hp', pekerjaan='$pekerjaan', tgl_daftar='$tgl_daftar' WHERE id=$id");
    }else{ // Tambah
        mysqli_query($conn,"INSERT INTO anggota(no_ktp,nama,jenis_kelamin,alamat,no_hp,pekerjaan,tgl_daftar) VALUES('$no_ktp','$nama','$jenis_kelamin','$alamat','$no_hp','$pekerjaan','$tgl_daftar')");
    }
}
?>