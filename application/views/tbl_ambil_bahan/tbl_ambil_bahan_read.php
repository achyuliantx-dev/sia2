
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA TBL_AMBIL_BAHAN</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Bahan</td>
				<td><?php echo $id_bahan; ?></td>
			</tr>
	
			<tr>
				<td>Tgl Ambil</td>
				<td><?php echo $tgl_ambil; ?></td>
			</tr>
	
			<tr>
				<td>Jumlah</td>
				<td><?php echo $jumlah; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('tbl_ambil_bahan') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>