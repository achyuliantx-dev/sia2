<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA DETAIL_PENJUALAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Id Penjualan <?php echo form_error('id_penjualan') ?></td><td><input type="text" class="form-control" name="id_penjualan" id="id_penjualan" placeholder="Id Penjualan" value="<?php echo $id_penjualan; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Id Produk <?php echo form_error('id_produk') ?></td><td><input type="text" class="form-control" name="id_produk" id="id_produk" placeholder="Id Produk" value="<?php echo $id_produk; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Jumlah <?php echo form_error('jumlah') ?></td><td><input type="text" class="form-control" name="jumlah" id="jumlah" placeholder="Jumlah" value="<?php echo $jumlah; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Harga Jual <?php echo form_error('harga_jual') ?></td><td><input type="text" class="form-control" name="harga_jual" id="harga_jual" placeholder="Harga Jual" value="<?php echo $harga_jual; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Total Harga <?php echo form_error('total_harga') ?></td><td><input type="text" class="form-control" name="total_harga" id="total_harga" placeholder="Total Harga" value="<?php echo $total_harga; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_detail_penjualan" value="<?php echo $id_detail_penjualan; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('detail_penjualan') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>