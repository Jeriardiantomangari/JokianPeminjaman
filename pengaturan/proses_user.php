<?php
include '../koneksi/koneksi.php';

$aksi = $_POST['aksi'] ?? '';

if ($aksi == 'ambil') {
    $id = $_POST['id'];
    $data = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
    echo json_encode(mysqli_fetch_assoc($data));
}

elseif ($aksi == 'hapus') {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
}

else {
    $id = $_POST['id'] ?? '';
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($id) {
        mysqli_query($conn, "UPDATE users SET username='$username', password='$password' WHERE id='$id'");
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
    }
}
?>
