
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA DETAIL_PEMBELIAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Pembelian</td>
				<td><?php echo $id_pembelian; ?></td>
			</tr>
	
			<tr>
				<td>Id Bahan</td>
				<td><?php echo $id_bahan; ?></td>
			</tr>

			<tr>
				<td>Nama Bahan</td>
				<td><?php echo $nama_bahan; ?></td>
			</tr>
	
			<tr>
				<td>Jumlah</td>
				<td><?php echo $jumlah; ?></td>
			</tr>
	
			<tr>
				<td>Harga Beli</td>
				<td><?php echo $harga_beli; ?></td>
			</tr>
	
			<tr>
				<td>Total Harga</td>
				<td><?php echo $sub_total; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('detail_pembelian') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>