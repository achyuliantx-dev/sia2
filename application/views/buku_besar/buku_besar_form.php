<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA BUKU_BESAR</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Id Akun <?php echo form_error('id_akun') ?></td><td><input type="text" class="form-control" name="id_akun" id="id_akun" placeholder="Id Akun" value="<?php echo $id_akun; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Tanggal Transaksi <?php echo form_error('tanggal_transaksi') ?></td>
						<td><input type="date" class="form-control" name="tanggal_transaksi" id="tanggal_transaksi" placeholder="Tanggal Transaksi" value="<?php echo $tanggal_transaksi; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Saldo Awal <?php echo form_error('saldo_awal') ?></td><td><input type="text" class="form-control" name="saldo_awal" id="saldo_awal" placeholder="Saldo Awal" value="<?php echo $saldo_awal; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Debit <?php echo form_error('debit') ?></td><td><input type="text" class="form-control" name="debit" id="debit" placeholder="Debit" value="<?php echo $debit; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Kredit <?php echo form_error('kredit') ?></td><td><input type="text" class="form-control" name="kredit" id="kredit" placeholder="Kredit" value="<?php echo $kredit; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Saldo Akhir <?php echo form_error('saldo_akhir') ?></td><td><input type="text" class="form-control" name="saldo_akhir" id="saldo_akhir" placeholder="Saldo Akhir" value="<?php echo $saldo_akhir; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_buku_besar" value="<?php echo $id_buku_besar; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('buku_besar') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>