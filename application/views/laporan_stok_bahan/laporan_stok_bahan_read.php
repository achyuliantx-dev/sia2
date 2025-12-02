
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL LAPORAN STOK BAHAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Bahan</td>
				<td><?php echo $id_bahan; ?></td>
			</tr>
	
			<tr>
				<td>Nama Bahan</td>
				<td><?php echo $nama_bahan; ?></td>
			</tr>
	
			<tr>
				<td>Stok Awal</td>
				<td><?php echo $stok_awal; ?></td>
			</tr>

			<tr>
				<td>Jumlah Beli</td>
				<td><?php echo $jumlah_beli; ?></td>
			</tr>

			<tr>
				<td>Stok Akhir</td>
				<td><?php echo $stok_akhir; ?></td>
			</tr>
			
			<tr>
				<td>Tanggal Laporan</td>
				<td><?php echo $tanggal_laporan; ?></td>
			</tr>

			<tr>
				<td></td>
				<td><a href="<?php echo site_url('laporan_stok_bahan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>