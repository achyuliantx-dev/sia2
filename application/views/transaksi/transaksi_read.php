
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA TRANSAKSI</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Tanggal Transaksi</td>
				<td><?php echo $tanggal_transaksi; ?></td>
			</tr>
	
			<tr>
				<td>Jenis Transaksi</td>
				<td><?php echo $jenis_transaksi; ?></td>
			</tr>
	
			<tr>
				<td>Keterangan</td>
				<td><?php echo $keterangan; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('transaksi') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>