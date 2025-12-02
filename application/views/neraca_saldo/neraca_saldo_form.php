<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA NERACA_SALDO</h3>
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
						<td width='200'>Saldo <?php echo form_error('saldo') ?></td><td><input type="text" class="form-control" name="saldo" id="saldo" placeholder="Saldo" value="<?php echo $saldo; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_neraca_saldo" value="<?php echo $id_neraca_saldo; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('neraca_saldo') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>