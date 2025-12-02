<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA DETAIL_JURNAL_PENUTUP</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
	
					<tr>
						<td width='200'>Id Jurnal Penutup <?php echo form_error('id_jurnal_penutup') ?></td><td><input type="text" class="form-control" name="id_jurnal_penutup" id="id_jurnal_penutup" placeholder="Id Jurnal Penutup" value="<?php echo $id_jurnal_penutup; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Id Akun <?php echo form_error('id_akun') ?></td><td><input type="text" class="form-control" name="id_akun" id="id_akun" placeholder="Id Akun" value="<?php echo $id_akun; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Debit <?php echo form_error('debit') ?></td><td><input type="text" class="form-control" name="debit" id="debit" placeholder="Debit" value="<?php echo $debit; ?>" /></td>
					</tr>
	
					<tr>
						<td width='200'>Kredit <?php echo form_error('kredit') ?></td><td><input type="text" class="form-control" name="kredit" id="kredit" placeholder="Kredit" value="<?php echo $kredit; ?>" /></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_detail_jurnal_penutup" value="<?php echo $id_detail_jurnal_penutup; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('detail_jurnal_penutup') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>