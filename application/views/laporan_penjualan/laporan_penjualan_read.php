
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL LAPORAN PENJUALAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Tanggal Laporan</td>
				<td><?php echo $tanggal_laporan; ?></td>
			</tr>
	
			<tr>
				<td>Total Penjualan</td>
				<td><?php echo $total_penjualan; ?></td>
			</tr>
	
			<tr>
				<td>Jumlah Produk Terjual</td>
				<td><?php echo $jumlah_produk_terjual; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('laporan_penjualan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>