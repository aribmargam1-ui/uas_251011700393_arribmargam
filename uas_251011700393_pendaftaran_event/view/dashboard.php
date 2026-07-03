<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

require_once '../model/EventModel.php';
$eventModel = new EventModel();
$keyword = isset($_GET['search']) ? $_GET['search'] : "";
$dataEvent = $eventModel->getEvents($keyword);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Manajemen Event</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f0f4f8; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 220px; background: #2c3e50; padding: 20px 15px; display: flex; flex-direction: column; }
        .sidebar h3 { color: #ecf0f1; font-size: 18px; margin-bottom: 30px; text-align: center; }
        .sidebar a { padding: 10px 12px; color: #bdc3c7; text-decoration: none; font-size: 14px; border-radius: 6px; margin-bottom: 4px; display: block; }
        .sidebar a.active, .sidebar a:hover { background: #34495e; color: #fff; }
        .sidebar .logout { margin-top: auto; color: #e74c3c; }
        .sidebar .logout:hover { background: #3d1f1f; }

        /* Main */
        .main { flex: 1; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .header h1 { font-size: 24px; color: #2c3e50; }
        .user { color: #7f8c8d; font-size: 14px; }

        /* Action Bar */
        .action-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px; flex-wrap: wrap; }
        .search-form { display: flex; gap: 8px; flex: 1; max-width: 350px; }
        .search-form input { flex: 1; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        .search-form input:focus { border-color: #3498db; outline: none; }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; font-size: 13px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #3498db; color: #fff; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #2ecc71; color: #fff; }
        .btn-success:hover { background: #27ae60; }
        .btn-warning { background: #f39c12; color: #fff; }
        .btn-warning:hover { background: #e67e22; }
        .btn-danger { background: #e74c3c; color: #fff; }
        .btn-danger:hover { background: #c0392b; }

        /* Table */
        .table-wrap { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #ecf0f1; padding: 12px 15px; text-align: left; font-weight: 600; color: #2c3e50; }
        td { padding: 12px 15px; border-bottom: 1px solid #ecf0f1; }
        tr:hover td { background: #f8f9fa; }
        .aksi a { margin-right: 8px; text-decoration: none; font-size: 13px; }
        .aksi a.edit { color: #3498db; }
        .aksi a.edit:hover { text-decoration: underline; }
        .aksi a.hapus { color: #e74c3c; }
        .aksi a.hapus:hover { text-decoration: underline; }
        .kosong { text-align: center; padding: 30px; color: #95a5a6; }
        .status-pending { background: #f39c12; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-confirm { background: #2ecc71; color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>📋 Manajemen</h3>
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="tambah_event.php">+ Tambah Data</a>
    <a href="cetak_pdf.php" target="_blank">📄 PDF</a>
    <a href="export_excel.php">📊 Excel</a>
    <a href="../controller/AuthController.php?action=logout" class="logout">🚪 Keluar</a>
</div>

<div class="main">
    <div class="header">
        <h1>📌 Data Pendaftaran Event</h1>
        <span class="user">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>

    <div class="action-bar">
        <form class="search-form" method="GET" action="dashboard.php">
            <input type="text" name="search" placeholder="Cari nama atau event..." value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
        <div>
            <a href="cetak_pdf.php" target="_blank" class="btn btn-warning">PDF</a>
            <a href="export_excel.php" class="btn btn-success">Excel</a>
            <a href="tambah_event.php" class="btn btn-primary">+ Tambah</a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Peserta</th>
                    <th>Nama Event</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($dataEvent) > 0): ?>
                    <?php foreach($dataEvent as $row): ?>
                    <tr>
                        <td><strong><?php echo $row['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($row['nama_peserta']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_event']); ?></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                        <td>
                            <?php if($row['status'] == 'confirm'): ?>
                                <span class="status-confirm">✅ Confirm</span>
                            <?php else: ?>
                                <span class="status-pending">⏳ Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="aksi">
                            <a href="edit_event.php?id=<?php echo $row['id']; ?>" class="edit">✏️ Edit</a>
                            <a href="../controller/hapus_event.php?id=<?php echo $row['id']; ?>" class="hapus" onclick="return confirm('Yakin hapus?');">🗑️ Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="kosong">📭 Tidak ada data ditemukan</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>