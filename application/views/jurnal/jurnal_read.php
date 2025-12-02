
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA JURNAL</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Transaksi</td>
				<td><?php echo $id_transaksi; ?></td>
			</tr>
	
			<tr>
				<td>Tanggal Jurnal</td>
				<td><?php echo $tanggal_jurnal; ?></td>
			</tr>

			<tr>
				<td>Debit</td>
				<td><?php echo $debet; ?></td>
			</tr>

			<tr>
				<td>Kredit</td>
				<td><?php echo $kredit; ?></td>
			</tr>
	
			<tr>
				<td>Keterangan</td>
				<td><?php echo $keterangan; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('jurnal') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>