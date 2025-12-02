
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA DETAIL_PENJUALAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Penjualan</td>
				<td><?php echo $id_penjualan; ?></td>
			</tr>
	
			<tr>
				<td>Id Produk</td>
				<td><?php echo $id_produk; ?></td>
			</tr>
			
			<tr>
				<td>Nama Produk</td>
				<td><?php echo $nama_produk; ?></td>
			</tr>
	
			<tr>
				<td>Jumlah</td>
				<td><?php echo $jumlah; ?></td>
			</tr>
	
			<tr>
				<td>Harga Jual</td>
				<td><?php echo $harga_jual; ?></td>
			</tr>
	
			<tr>
				<td>Total Harga</td>
				<td><?php echo $total_harga; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('detail_penjualan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>