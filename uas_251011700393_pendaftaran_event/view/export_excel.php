<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

require_once '../model/EventModel.php';
$eventModel = new EventModel();
$dataEvent = $eventModel->getEvents();

// Memanipulasi HTTP Header agar halaman dibaca sebagai Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Event_251011700433.xls");
?>
<table border="1">
    <tr>
        <th colspan="5">LAPORAN PENDAFTARAN EVENT</th>
    </tr>
    <tr>
        <th>ID / NIM</th>
        <th>Nama Peserta</th>
        <th>Nama Event</th>
        <th>Tanggal Daftar</th>
        <th>Status</th>
    </tr>
    <?php foreach($dataEvent as $row): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nama_peserta']; ?></td>
        <td><?php echo $row['nama_event']; ?></td>
        <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>