<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }
require_once '../model/EventModel.php';

if (!isset($_GET['id'])) { header("Location: dashboard.php"); exit; }

$eventModel = new EventModel();
$data = $eventModel->getEventById($_GET['id']);
if (!$data) { echo "Data tidak ditemukan!"; exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Event</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f0f4f8; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .box { background: #fff; padding: 35px 40px; border-radius: 10px; width: 100%; max-width: 480px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .box h2 { color: #2c3e50; font-size: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #2c3e50; margin-bottom: 4px; }
        input[type="text"], select { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; background: #fff; }
        input[type="text"]:focus, select:focus { border-color: #f39c12; outline: none; }
        input[type="text"][disabled] { background: #ecf0f1; color: #7f8c8d; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; text-decoration: none; text-align: center; flex: 1; }
        .btn-primary { background: #f39c12; color: #fff; }
        .btn-primary:hover { background: #e67e22; }
        .btn-secondary { background: #ecf0f1; color: #2c3e50; }
        .btn-secondary:hover { background: #d5dbdb; }
        .file-info { background: #f8f9fa; padding: 8px 12px; border-radius: 6px; font-size: 13px; color: #7f8c8d; }
    </style>
</head>
<body>
    <div class="box">
        <h2>✏️ Edit Pendaftaran</h2>
        <form action="../controller/EventProcess.php" method="POST">
            <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($data['id']); ?>">
            <div class="form-group">
                <label>ID (Tidak dapat diubah)</label>
                <input type="text" value="<?php echo htmlspecialchars($data['id']); ?>" disabled>
            </div>
            <div class="form-group">
                <label>Nama Peserta</label>
                <input type="text" name="nama_peserta" value="<?php echo htmlspecialchars($data['nama_peserta']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Event</label>
                <input type="text" name="nama_event" value="<?php echo htmlspecialchars($data['nama_event']); ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="pending" <?php echo ($data['status'] == 'pending') ? 'selected' : ''; ?>>⏳ Pending</option>
                    <option value="confirm" <?php echo ($data['status'] == 'confirm') ? 'selected' : ''; ?>>✅ Confirm</option>
                </select>
            </div>
            <div class="file-info">
                📎 File saat ini: <?php echo basename($data['file_bukti']); ?>
            </div>
            <div class="btn-group">
                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</body>
</html>