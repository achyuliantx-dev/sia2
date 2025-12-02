<?php
$pdf = new Pdf('L', 'mm', 'F4', true, 'UTF-8', false);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetTitle('LAPORAN LABA RUGI');
$pdf->setFooterMargin(10);
$pdf->SetAuthor('Author');
$pdf->SetDisplayMode('real', 'default');
$pdf->SetFont('Times', '', 10);
$pdf->SetMargins(10, 10, 10, true);

date_default_timezone_set('Asia/Jakarta');
$currentDate = date(' d F Y H:i:s'); 
$html='
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title></title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <style>
    .text-center {
        vertical-align: middle;
        text-align: center;
    }
    .text-left {
        vertical-align: middle;
        text-align: left;
    }

    .dashed {
        border: 2px dashed gray;
        padding-left: 1em;
        padding-right: 1em;
        font-family: monospace;
    }
    .solid {
        border: 2px solid gray;
        padding-left: .75em;
        padding-right: .75em;
        margin-left: 1em;
        margin-right: .5em;
        font-family: monospace;
    }
    .solid:first-child {
        margin-left: 0;
    }
    
    .text-center{
        text-align:center;
    }

    .text-right{
        text-align:right;
    }

  </style>
</head>
<body style= "padding: 0 auto">

<table width="100%" style="font-size: 12pt; padding: 2px">
    <tr><td class="text-center" colspan="2"><h2>LAPORAN LABA RUGI</h2></td> </tr>
    <tr><td class="text-center" colspan="2"></td></tr>
    <tr><td class="text-right" colspan="2"><b>'.$currentDate.'</b></td></tr>
</table>

<table width="100%"  border="1" style="font-size: 12pt; padding: 4px;" >
    <tr>
        <th class="text-center" width="5%">No</th>
        <th class="text-center" width="20%">Tanggal Laporan</th>
        <th class="text-center" width="15%">Pendapatan</th>
        <th class="text-center" width="15%">Biaya Penjualan</th>
        <th class="text-center" width="15%">Biaya Operasional</th>
        <th class="text-center" width="15%">Laba Kotor</th>
        <th class="text-center" width="15%">Laba Bersih</th>
    </tr>';

    $no = 1;
    foreach ($laporan as $row) {
      
        $html.= '
        <tr>
        <td class="text-center">' . $no . '</td>
        <td class="text-left">' . $row->tanggal_laporan . '</td>
        <td class="text-left">' . $row->pendapatan . '</td>
        <td class="text-left">' . $row->biaya_penjualan . '</td>
        <td class="text-left">' . $row->biaya_operasional . '</td>
        <td class="text-left">' . $row->laba_kotor . '</td>
        <td class="text-left">' . $row->laba_bersih . '</td>
        </tr>';
        $no++;
    }



$html.= '
</table>';

$pdf->AddPage('L', 'F4');
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('laporan_laba_rugi.pdf', 'I');
?>