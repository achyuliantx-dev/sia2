
<div class="content-wrapper">
	
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title">DETAIL DATA NERACA_SALDO</h3>
			</div>
		
		<table class='table table-bordered'>        

	
			<tr>
				<td>Id Akun</td>
				<td><?php echo $id_akun; ?></td>
			</tr>
	
			<tr>
				<td>Tanggal Laporan</td>
				<td><?php echo $tanggal_laporan; ?></td>
			</tr>
	
			<tr>
				<td>Saldo</td>
				<td><?php echo $saldo; ?></td>
			</tr>
	
			<tr>
				<td></td>
				<td><a href="<?php echo site_url('neraca_saldo') ?>" class="btn btn-default">Kembali</a></td>
			</tr>
	
		</table>
		</div>
	</section>
</div>