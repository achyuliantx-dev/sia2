<div class="content-wrapper">
	<section class="content">
		<div class="box box-warning box-solid">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo strtoupper($button) ?> DATA BUKTI PEMBELIAN</h3>
			</div>
			<form action="<?php echo $action; ?>" method="post">
			
				<table class='table table-bordered'>
					
					<tr>
						<td width='200'>Id Pembelian<?php echo form_error('id_pembelian') ?></td>
						<td>
							<select class="form-control select2" name="id_pembelian" id="id_pembelian">
								<option value="">Silahkan Pilih</option>
			                    <?php foreach ($dtpembelian as $option): ?>
			                      <option value="<?= $option->id_pembelian ?>"><?= $option->id_pembelian?></option>
			                    <?php endforeach; ?>
							</select>
						</td>
					</tr>
	
					<tr>
						<td width='200'>Tanggal Bukti <?php echo form_error('tanggal_bukti') ?></td><td><input type="date" class="form-control" name="tanggal_bukti" id="tanggal_bukti" value="<?php echo $tanggal_bukti; ?>"/></td>
					</tr>

					<tr>
						<td width='200'>Foto Bukti<?php echo form_error('foto') ?></td><td><input type="file" class="form-control" name="foto" id="foto" placeholder="Foto Bukti" accept="image/*" value="<?php echo $foto;?>" readonly/></td>
					</tr>

					<tr>
						<td width='200'>Keterangan<?php echo form_error('keterangan') ?></td><td><input type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan" value="<?php echo $keterangan; ?>"/></td>
					</tr>
	
					<tr>
						<td></td>
						<td>
							<input type="hidden" name="id_laporan" value="<?php echo $id_laporan; ?>" /> 
							<button type="submit" class="btn btn-danger"><i class="fa fa-floppy-o"></i> <?php echo $button ?></button> 
							<a href="<?php echo site_url('laporan_penjualan') ?>" class="btn btn-info"><i class="fa fa-sign-out"></i> Kembali</a>
						</td>
					</tr>
	
				</table>
			</form>
		</div>
	</section>
</div>