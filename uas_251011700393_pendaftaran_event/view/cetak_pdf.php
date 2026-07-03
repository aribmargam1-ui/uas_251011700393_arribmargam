<?php
require_once '../model/eventmodel.php';
require_once '../libs/fpdf.php';

$model = new EventModel();
$data = $model->getEvents();

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',16);
        $this->Cell(190,10,'LAPORAN DATA PENDAFTAR EVENT',0,1,'C');
        $this->Ln(5);

        $this->SetFont('Arial','B',10);
        $this->Cell(10,10,'No',1,0,'C');
        $this->Cell(45,10,'Nama Peserta',1,0,'C');
        $this->Cell(45,10,'Nama Event',1,0,'C');
        $this->Cell(35,10,'Tanggal',1,0,'C');
        $this->Cell(30,10,'Status',1,1,'C');
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

$no = 1;

foreach ($data as $row)
{
    $pdf->Cell(10,10,$no++,1,0,'C');
    $pdf->Cell(45,10,$row['nama_peserta'],1);
    $pdf->Cell(45,10,$row['nama_event'],1);
    $pdf->Cell(35,10,$row['tanggal_daftar'],1);
    $pdf->Cell(30,10,$row['status'],1);
    $pdf->Ln();
}

$pdf->Output('I','Laporan_Pendaftaran_Event.pdf');
?>