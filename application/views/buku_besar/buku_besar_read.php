
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA BUKU_BESAR</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Akun</td>
				<td><?php echo $id_akun; ?></td>
			</tr>
	
			<tr>
				<td>Tanggal Transaksi</td>
				<td><?php echo $tanggal_transaksi; ?></td>
			</tr>
	
			<tr>
				<td>Saldo Awal</td>
				<td><?php echo $saldo_awal; ?></td>
			</tr>
	
			<tr>
				<td>Debit</td>
				<td><?php echo $debit; ?></td>
			</tr>
	
			<tr>
				<td>Kredit</td>
				<td><?php echo $kredit; ?></td>
			</tr>
	
			<tr>
				<td>Saldo Akhir</td>
				<td><?php echo $saldo_akhir; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('buku_besar') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>