<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA LAPORAN_KEUANGAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Tanggal Laporan <?php echo form_error('tanggal_laporan') ?></td>
						<td><input type="date" class="form-control" name="tanggal_laporan" id="tanggal_laporan" placeholder="Tanggal Laporan" value="<?php echo $tanggal_laporan; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Pendapatan <?php echo form_error('pendapatan') ?></td><td><input type="text" class="form-control" name="pendapatan" id="pendapatan" placeholder="Pendapatan" value="<?php echo $pendapatan; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Harga Pokok Penjualan <?php echo form_error('harga_pokok_penjualan') ?></td><td><input type="text" class="form-control" name="harga_pokok_penjualan" id="harga_pokok_penjualan" placeholder="Harga Pokok Penjualan" value="<?php echo $harga_pokok_penjualan; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Laba Kotor <?php echo form_error('laba_kotor') ?></td><td><input type="text" class="form-control" name="laba_kotor" id="laba_kotor" placeholder="Laba Kotor" value="<?php echo $laba_kotor; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Biaya Operasional <?php echo form_error('biaya_operasional') ?></td><td><input type="text" class="form-control" name="biaya_operasional" id="biaya_operasional" placeholder="Biaya Operasional" value="<?php echo $biaya_operasional; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Laba Bersih <?php echo form_error('laba_bersih') ?></td><td><input type="text" class="form-control" name="laba_bersih" id="laba_bersih" placeholder="Laba Bersih" value="<?php echo $laba_bersih; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_laporan" value="<?php echo $id_laporan; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('laporan_keuangan') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>