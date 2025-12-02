
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA TBL_RETUR_BAHAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Bahan</td>
				<td><?php echo $id_bahan; ?></td>
			</tr>
	
			<tr>
				<td>Tgl Retur</td>
				<td><?php echo $tgl_retur; ?></td>
			</tr>
	
			<tr>
				<td>Jumlah</td>
				<td><?php echo $jumlah; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('tbl_retur_bahan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>