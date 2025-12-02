
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL LAPORAN STOK PRODUK</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Produk</td>
				<td><?php echo $id_produk; ?></td>
			</tr>
	
			<tr>
				<td>Nama Produk</td>
				<td><?php echo $nama_produk; ?></td>
			</tr>
	
			<tr>
				<td>Stok Awal</td>
				<td><?php echo $stok_awal; ?></td>
			</tr>

			<tr>
				<td>Jumlah Terjual</td>
				<td><?php echo $jumlah_terjual; ?></td>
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
				<td><a href="<?php echo site_url('laporan_stok_produk') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>