
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA PRODUK</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Nama Produk</td>
				<td><?php echo $nama_produk; ?></td>
			</tr>
	
			<tr>
				<td>Harga Satuan</td>
				<td><?php echo $harga_satuan; ?></td>
			</tr>
	
			<tr>
				<td>Stok</td>
				<td><?php echo $stok; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('produk') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>