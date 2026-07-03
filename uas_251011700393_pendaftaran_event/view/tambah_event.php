<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Event</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f0f4f8; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .box { background: #fff; padding: 35px 40px; border-radius: 10px; width: 100%; max-width: 480px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .box h2 { color: #2c3e50; font-size: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #2c3e50; margin-bottom: 4px; }
        input[type="text"], input[type="number"], input[type="file"] { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        input:focus { border-color: #3498db; outline: none; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; text-decoration: none; text-align: center; flex: 1; }
        .btn-primary { background: #3498db; color: #fff; }
        .btn-primary:hover { background: #2980b9; }
        .btn-secondary { background: #ecf0f1; color: #2c3e50; }
        .btn-secondary:hover { background: #d5dbdb; }
        .info { background: #e8f4fd; padding: 10px; border-radius: 6px; font-size: 13px; color: #2c3e50; margin-bottom: 15px; }
        .info strong { color: #3498db; }
    </style>
</head>
<body>
    <div class="box">
        <h2>➕ Tambah Pendaftaran</h2>
        <div class="info">
            💡 <strong>Status</strong> akan otomatis <strong>Pending</strong> dan bisa diubah nanti di halaman Edit.
        </div>
        <form action="../controller/EventProcess.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>ID / NIM</label>
                <input type="number" name="id" placeholder="Contoh: 0416049203" required>
            </div>
            <div class="form-group">
                <label>Nama Peserta</label>
                <input type="text" name="nama_peserta" required>
            </div>
            <div class="form-group">
                <label>Nama Event</label>
                <input type="text" name="nama_event" required>
            </div>
            <div class="form-group">
                <label>File Bukti (JPG/PNG/PDF)</label>
                <input type="file" name="file_bukti" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <div class="btn-group">
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>