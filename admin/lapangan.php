<?php
session_start();
include "../config/koneksi.php";

// --- LOGIKA EDIT: Mengambil data yang akan diedit ---
$id_edit = ""; $nama_edit = ""; $harga_edit = ""; $foto_edit = "";
if (isset($_GET['edit'])) {
    $id_get = $_GET['edit'];
    $edit_res = mysqli_query($conn, "SELECT * FROM lapangan WHERE id = $id_get");
    $data_edit = mysqli_fetch_assoc($edit_res);
    if ($data_edit) {
        $id_edit = $data_edit['id'];
        $nama_edit = $data_edit['nama_lapangan'];
        $harga_edit = $data_edit['harga'];
        $foto_edit = $data_edit['foto'];
    }
}

// --- LOGIKA SIMPAN (TAMBAH) ---
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $foto = $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/lapangan/".$foto);

    mysqli_query($conn,"INSERT INTO lapangan (nama, harga, foto) VALUES ('$nama','$harga','$foto')");
    header("Location: " . $_SERVER['PHP_SELF']); // Refresh halaman
}

// --- LOGIKA UPDATE (EDIT) ---
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $foto_baru = $_FILES['foto']['name'];

    if ($foto_baru != "") {
        // Jika upload foto baru
        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/lapangan/".$foto_baru);
        mysqli_query($conn, "UPDATE lapangan SET nama='$nama', harga='$harga', foto='$foto_baru' WHERE id=$id");
    } else {
        // Jika tidak ganti foto
        mysqli_query($conn, "UPDATE lapangan SET nama='$nama', harga='$harga' WHERE id=$id");
    }
    header("Location: " . $_SERVER['PHP_SELF']);
}

// --- LOGIKA HAPUS ---
if (isset($_GET['hapus'])) {
    mysqli_query($conn,"DELETE FROM lapangan WHERE id=".$_GET['hapus']);
    header("Location: " . $_SERVER['PHP_SELF']);
}

$q = mysqli_query($conn,"SELECT * FROM lapangan");
?>
<!DOCTYPE html>
<html>
<head>
<title>Data Lapangan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include "layout/navbar.php"; ?>

<div class="container mt-4">
    <h4>🏟️ Data Lapangan</h4>

    <div class="card p-3 mb-4 shadow-sm">
        <h5><?= isset($_GET['edit']) ? "Edit Lapangan" : "Tambah Lapangan Baru" ?></h5>
        <form method="post" enctype="multipart/form-data" class="row g-2">
            <input type="hidden" name="id" value="<?= $id_edit ?>">
            
            <div class="col-md-3">
                <label class="small">Nama Lapangan</label>
                <input name="nama" class="form-control" placeholder="Nama Lapangan" value="<?= $nama_edit ?>" required>
            </div>
            <div class="col-md-3">
                <label class="small">Harga / Jam</label>
                <input name="harga" type="number" class="form-control" placeholder="Harga / Jam" value="<?= $harga_edit ?>" required>
            </div>
            <div class="col-md-3">
                <label class="small">Foto (<?= $id_edit ? "Opsional" : "Wajib" ?>)</label>
                <input type="file" name="foto" class="form-control" <?= $id_edit ? "" : "required" ?>>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <?php if (isset($_GET['edit'])): ?>
                    <button name="update" class="btn btn-warning w-100">Update</button>
                    <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary w-100">Batal</a>
                <?php else: ?>
                    <button name="simpan" class="btn btn-success w-100">Tambah</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Foto</th><th>Nama</th><th>Harga</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($d=mysqli_fetch_assoc($q)){ ?>
            <tr>
                <td><img src="../uploads/lapangan/<?= $d['foto'] ?>" width="80" class="rounded"></td>
                <td class="align-middle"><?= $d['nama_lapangan'] ?></td>
                <td class="align-middle">Rp <?= number_format($d['harga']) ?></td>
                <td class="align-middle">
                    <a href="?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus lapangan ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>