
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA LAPORAN_KEUANGAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Tanggal Laporan</td>
				<td><?php echo $tanggal_laporan; ?></td>
			</tr>
	
			<tr>
				<td>Pendapatan</td>
				<td><?php echo $pendapatan; ?></td>
			</tr>
	
			<tr>
				<td>Harga Pokok Penjualan</td>
				<td><?php echo $harga_pokok_penjualan; ?></td>
			</tr>
	
			<tr>
				<td>Laba Kotor</td>
				<td><?php echo $laba_kotor; ?></td>
			</tr>
	
			<tr>
				<td>Biaya Operasional</td>
				<td><?php echo $biaya_operasional; ?></td>
			</tr>
	
			<tr>
				<td>Laba Bersih</td>
				<td><?php echo $laba_bersih; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('laporan_keuangan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>