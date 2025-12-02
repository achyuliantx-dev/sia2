
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA PERUBAHAN MODAL</h3>
			</div>
		
		<table class='table table-bordered'>        

			<tr>
				<td>Tanggal Laporan</td>
				<td><?php echo $tanggal_perubahan; ?></td>
			</tr>
	
			<tr>
				<td>Modal Awal</td>
				<td><?php echo $modal_awal; ?></td>
			</tr>

			<tr>
				<td>Total Laba Bersih</td>
				<td><?php echo $total_laba_bersih; ?></td>
			</tr>

			<tr>
				<td>Modal Akhir</td>
				<td><?php echo $modal_akhir; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('perubahan_modal') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>