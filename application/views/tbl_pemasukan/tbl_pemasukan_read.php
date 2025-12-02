
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA TBL_PEMASUKAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Nama Pemasukan</td>
				<td><?php echo $nama_pemasukan; ?></td>
			</tr>
	
			<tr>
				<td>Id Akun</td>
				<td><?php echo $id_akun; ?></td>
			</tr>
	
			<tr>
				<td>Jenis Transaksi</td>
				<td><?php echo $jenis_transaksi; ?></td>
			</tr>
	
			<tr>
				<td>Tgl Pemasukan</td>
				<td><?php echo $tgl_pemasukan; ?></td>
			</tr>
	
			<tr>
				<td>Nominal</td>
				<td><?php echo $nominal; ?></td>
			</tr>
	
			<tr>
				<td>Keterangan</td>
				<td><?php echo $keterangan; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('tbl_pemasukan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>