<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA DETAIL_PEMBELIAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Id Pembelian <?php echo form_error('id_pembelian') ?></td><td><input type="text" class="form-control" name="id_pembelian" id="id_pembelian" placeholder="Id Pembelian" value="<?php echo $id_pembelian; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Id Bahan <?php echo form_error('id_bahan') ?></td><td><input type="text" class="form-control" name="id_produk" id="id_produk" placeholder="Id Produk" value="<?php echo $id_produk; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Jumlah <?php echo form_error('jumlah') ?></td><td><input type="text" class="form-control" name="jumlah" id="jumlah" placeholder="Jumlah" value="<?php echo $jumlah; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Harga Beli <?php echo form_error('harga_beli') ?></td><td><input type="text" class="form-control" name="harga_beli" id="harga_beli" placeholder="Harga Beli" value="<?php echo $harga_beli; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Total Harga <?php echo form_error('sub_total') ?></td><td><input type="text" class="form-control" name="total_harga" id="total_harga" placeholder="Total Harga" value="<?php echo $total_harga; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_detail_pembelian" value="<?php echo $id_detail_pembelian; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('detail_pembelian') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>