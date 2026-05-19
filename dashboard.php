<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $insert = mysqli_query($koneksi, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
    if ($insert) {
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Gagal! Username mungkin sudah terdaftar.');</script>";
    }
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
    header("Location: dashboard.php");
}

$tampil = mysqli_query($koneksi, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi CRUD Akun</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #dbeeff; margin: 0; padding: 40px; color: #333; }
        .header-section { margin-bottom: 30px; position: relative; }
        .header-section h1 { margin: 0; font-size: 32px; color: #2c3e50; }
        .header-section p { margin: 5px 0 0 0; font-size: 18px; color: #555; }
        .logout-btn { position: absolute; right: 0; top: 10px; background-color: #d9534f; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .logout-btn:hover { background-color: #c9302c; }
        .main-container { display: flex; gap: 40px; align-items: flex-start; }
        .col-form { flex: 1; min-width: 300px; }
        .col-table { flex: 2; min-width: 500px; }
        h3 { font-size: 22px; margin-top: 0; margin-bottom: 20px; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; color: #444; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background: white; }
        .btn-submit { width: 100%; padding: 12px; background-color: #46b5d1; border: none; color: white; font-size: 16px; font-weight: bold; border-radius: 4px; cursor: pointer; margin-top: 10px; }
        .btn-submit:hover { background-color: #3ca1bc; }
        table { width: 100%; border-collapse: collapse; background-color: white; border-radius: 4px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { padding: 12px 15px; text-align: left; }
        th { background-color: #eaf4fd; color: #444; font-weight: bold; border-bottom: 2px solid #cbdbeb; }
        tr { border-bottom: 1px solid #f0f0f0; }
        tr:nth-child(even) { background-color: #f9fbfd; }
        .btn-action { display: inline-block; padding: 6px 12px; text-decoration: none; color: white; font-weight: bold; font-size: 14px; border-radius: 4px; margin-right: 5px; }
        .btn-edit { background-color: #5cb85c; }
        .btn-delete { background-color: #d9534f; }
        .btn-delete:hover { background-color: #c9302c; }
    </style>
</head>
<body>
<div class="header-section">
    <h1>Aplikasi CRUD Manajemen Akun</h1>
    <p>Tugas Kuliah Kelola Akun</p>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>
<div class="main-container">
    <div class="col-form">
        <h3>Form Tambah Akun</h3>
        <form action="" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username baru..." required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password baru..." required>
            </div>
            <button type="submit" name="tambah" class="btn-submit">Tambah Akun</button>
        </form>
    </div>
    <div class="col-table">
        <h3>Tabel Daftar Akun</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($tampil)) : ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['password']); ?></td>
                    <td>
                        <a href="#" class="btn-action btn-edit" onclick="alert('Fitur edit bisa dikembangkan nanti!')">Edit</a>
                        <a href="dashboard.php?hapus=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin menghapus akun?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>