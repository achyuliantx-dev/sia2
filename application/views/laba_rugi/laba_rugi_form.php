<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA LABA RUGI</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
		
					<tr>
						<td width='200'>Tanggal Transaksi <?php echo form_error('tanggal_transaksi') ?></td>
						<td><input type="date" class="form-control" name="tanggal_transaksi" id="tanggal_transaksi" placeholder="Tanggal Transaksi" value="<?php echo $tanggal_transaksi; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Pendapatan <?php echo form_error('pendapatan') ?></td><td><input type="text" class="form-control" name="pendapatan" id="pendapatan" placeholder="Pendapatan" value="<?php echo $pendapatan; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Biaya Penjualan <?php echo form_error('biaya_penjualan') ?></td><td><input type="text" class="form-control" name="biaya_penjualan" id="biaya_penjualan" placeholder="Biaya Penjualan" value="<?php echo $biaya_penjualan; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Biaya Operasional <?php echo form_error('biaya_operasional') ?></td><td><input type="text" class="form-control" name="biaya_operasional" id="biaya_operasional" placeholder="Biaya Operasional" value="<?php echo $biaya_operasional; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Laba Kotor <?php echo form_error('laba_kotor') ?></td><td><input type="text" class="form-control" name="laba_kotor" id="laba_kotor" placeholder="Laba Kotor" value="<?php echo $laba_kotor; ?>" /></td>
					</tr>

					<tr>
						<td width='200'>Laba Bersih <?php echo form_error('laba_bersih') ?></td><td><input type="text" class="form-control" name="laba_bersih" id="laba_bersih" placeholder="Laba Bersih" value="<?php echo $laba_bersih; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_laba_rugi" value="<?php echo $id_laba_rugi; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('neraca_lajur') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>