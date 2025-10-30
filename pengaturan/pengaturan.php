<?php 
include '../koneksi/sidebar.php'; 
include '../koneksi/koneksi.php'; 
?>

<!-- CDN jQuery dan DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<style>
  body {
    margin: 0;
    background-size: cover;
  }

  .konten-utama {
    margin-left: 250px;
    margin-top: 60px;
    padding: 30px;
    min-height: calc(100vh - 60px);
    font-family: Arial, sans-serif;
  }

  .konten-utama h2 {
    margin-bottom: 20px;
    color: #000000ff;
  }

  .kartu {
    background: rgba(255, 255, 255, 0.85);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(4px);
  }

  .tombol {
    border: none;
    border-radius: 5px;
    cursor: pointer;
    color: white;
    font-size: 12px;
    transition: 0.3s;
  }

  .tombol:hover { opacity: 0.85; }

  .tombol-tambah { background-color: #00b4ff; padding: 8px 15px; margin-bottom: 10px; }
  .tombol-edit { background-color: #007bff; padding: 6px 10px; margin: 2px; }
  .tombol-hapus { background-color: #dc3545; padding: 6px 10px; margin: 2px; }

   .tabel-users {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    table-layout: fixed;
  }

  .tabel-users th {
    background-color: #8bc9ff;
    color: #333;
    text-align: left;
    padding: 12px 15px;
  }

  .tabel-users td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
  }

  .tabel-users tr:hover {
    background-color: #f1f1f1;
  }

 .kotak-modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  justify-content: center;
  align-items: center;
}

.isi-modal {
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(8px);
  padding: 30px;
  border-radius: 16px;
  width: 350px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
  position: relative;
  animation: fadeIn 0.3s ease;
}

.tutup-modal {
  position: absolute;
  right: 15px;
  top: 10px;
  font-size: 22px;
  color: #333;
  cursor: pointer;
  transition: 0.2s;
}
.tutup-modal:hover {
  color: red;
}

#judulModal {
  margin-bottom: 20px;
  text-align: center;
  color: #333;
}

/* Label */
.isi-modal label {
  display: block;
  font-size: 14px;
  color: #333;
  margin-bottom: 5px;
  font-weight: 500;
  text-align:left;
}

/* Input */
.isi-modal input[type="text"],
.isi-modal input[type="password"] {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  outline: none;
  transition: border-color 0.2s;
  font-size: 14px;
}
.isi-modal input:focus {
  border-color: #007bff;
}

/* Tombol simpan */
.btn-simpan {
  width: 100%;
  background: #007bff;
  color: white;
  padding: 10px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.3s;
  font-weight: bold;
}
.btn-simpan:hover {
  background: #0056b3;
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
  <h2>Manajemen Akun</h2>
  <div class="kartu">
    <button class="tombol tombol-tambah" onclick="tambahUser()"><i class="fa-solid fa-plus"></i> Tambah Akun</button>
    <table id="tabel-users" class="tabel-users">
      <thead>
        <tr>
          <th>No.</th>
          <th>Username</th>
          <th>Password</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no=1;
        $query = mysqli_query($conn,"SELECT * FROM users ORDER BY id ASC");
        while($row=mysqli_fetch_assoc($query)) {
        ?>
        <tr>
          <td data-label="No"><?php echo $no++; ?></td>
          <td data-label="Username"><?php echo $row['username']; ?></td>
          <td data-label="Pasword"><?php echo $row['password']; ?></td>
          <td data-label="Aksi">
            <button class="tombol tombol-edit" onclick="editUser(<?php echo $row['id']; ?>)">
              <i class="fa-solid fa-pen-to-square"></i> Edit
            </button>
            <button class="tombol tombol-hapus" onclick="hapusUser(<?php echo $row['id']; ?>)">
              <i class="fa-solid fa-trash"></i> Hapus
            </button>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="modalUser" class="kotak-modal">
  <div class="isi-modal">
    <span class="tutup-modal" onclick="tutupModal()">&times;</span>
    <h3 id="judulModal">Tambah Akun</h3>

    <form id="formUser">
      <input type="hidden" name="id" id="idUser">

      <label for="username">Username</label>
      <input type="text" name="username" id="username" placeholder="Masukkan username" required>

      <label for="password">Password</label>
      <input type="text" name="password" id="password" placeholder="Masukkan password" required>

      <button type="submit" class="btn-simpan">Simpan</button>
    </form>
  </div>
</div>


<script>

  function tambahUser() {
    $('#formUser')[0].reset();
    $('#judulModal').text('Tambah Akun');
    $('#modalUser').css('display', 'flex');
  }

  function editUser(id) {
    $.post('proses_user.php', { aksi: 'ambil', id: id }, function(data) {
      let obj = JSON.parse(data);
      $('#judulModal').text('Edit Akun');
      $('#idUser').val(obj.id);
      $('#username').val(obj.username);
      $('#password').val(obj.password);
      $('#modalUser').css('display', 'flex');
    });
  }

  function hapusUser(id) {
    if (confirm('Yakin ingin menghapus akun ini?')) {
      $.post('proses_user.php', { aksi: 'hapus', id: id }, function() {
        alert('Akun berhasil dihapus!');
        location.reload();
      });
    }
  }

  function tutupModal() {
    $('#modalUser').hide();
  }

  $('#formUser').submit(function(e) {
    e.preventDefault();
    const id = $('#idUser').val();
    const pesan = id ? 'Akun berhasil diubah!' : 'Akun baru berhasil ditambahkan!';
    $.post('proses_user.php', $(this).serialize(), function() {
      $('#modalUser').hide();
      alert(pesan);
      location.reload();
    });
  });
</script>
